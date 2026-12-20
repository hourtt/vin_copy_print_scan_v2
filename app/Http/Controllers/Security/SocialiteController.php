<?php

namespace App\Http\Controllers\Security;

use App\Http\Controllers\Controller;
use App\Models\ConnectedAccount;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialiteController extends Controller
{
    
    private const ALLOWED_PROVIDERS = ['google', 'github'];

    private function ensureSupportedProvider(string $provider): void
    {
        abort_unless(in_array($provider, self::ALLOWED_PROVIDERS, true), 404);
    }

    /**
     * Redirect the user to the provider authentication page.
     */
    public function redirect(string $provider)
    {
        $this->ensureSupportedProvider($provider);

        return Socialite::driver($provider)->redirect();
    }

    /**
     * Obtain the user information from the provider.
     */
    public function callback(string $provider)
    {
        $this->ensureSupportedProvider($provider);

        try {
            /** @var \Laravel\Socialite\Two\User $socialUser */
            $socialUser = Socialite::driver($provider)->user();
        } catch (Exception $e) {
            return redirect()->route('login')->withErrors([
                'error' => 'Unable to authenticate with '.ucfirst($provider).'. Please try again.',
            ]);
        }
        //* get provider id and cast to string (Since provider id is integer and database column is varchar)
        $providerId = (string) $socialUser->getId();
        // 1. If user is already authenticated, link the account
        if (Auth::check()) {
            /** @var User $user */
            $user = Auth::user();

            // FIXED: Query ConnectedAccount globally to check across all users
            /** @var ConnectedAccount|null $existingConnection */
            $existingConnection = ConnectedAccount::where('provider_name', $provider)
                ->where('provider_id', $providerId)
                ->first();

            if ($existingConnection && $existingConnection->user_id !== $user->id) {
                return redirect()->route('profile.edit')->withErrors([
                    'error' => 'This '.ucfirst($provider).' account is already linked to another user.',
                ]);
            }

            // Update or create the connection for the logged-in user
            $user->connectedAccounts()->updateOrCreate(
                [
                    'provider_name' => $provider,
                    'provider_id' => $providerId,
                ],
            );

            return redirect()->route('profile.edit')->with('status', 'account-connected');
        }

        // 2. User is guest: check if this social account is already linked
        $connectedAccount = ConnectedAccount::where('provider_name', $provider)
            ->where('provider_id', $providerId)
            ->first();

        if ($connectedAccount) {
            $user = $connectedAccount->user;

            if ($redirect = $this->denyDisallowedUser($user)) {
                return $redirect;
            }

            Auth::login($user);

            return redirect()->intended(route('dashboard', absolute: false));
        }

        // 3. Ensure the provider supplied an email address before attempting lookup or registration
        $email = $socialUser->getEmail();

        if (! $email) {
            return redirect()->route('login')->withErrors([
                'error' => 'Your '.ucfirst($provider).' account does not provide a public email address. Please make your email address public in your '.ucfirst($provider).' settings and try again.',
            ]);
        }

        // 4. See if a user with this email already exists
        $user = User::where('email', $email)->first();

        if ($user) {
            if ($redirect = $this->denyDisallowedUser($user)) {
                return $redirect;
            }

            if (! $this->isProviderEmailVerified($provider, $socialUser)) {
                return redirect()->route('login')->withErrors([
                    'error' => 'Your '.ucfirst($provider).' email address must be verified before it can be linked to an existing account.',
                ]);
            }

            // Invalidate any unverified pre-registered password to prevent account takeover.
            if (is_null($user->email_verified_at)) {
                $user->forceFill([
                    'password' => null,
                    'email_verified_at' => now(),
                ])->save();
            }

            $user->connectedAccounts()->create([
                'provider_name' => $provider,
                'provider_id' => $providerId,
            ]);

            Auth::login($user);

            return redirect()->intended(route('dashboard', absolute: false));
        }

        if (! $this->isProviderEmailVerified($provider, $socialUser)) {
            return redirect()->route('login')->withErrors([
                'error' => 'Your '.ucfirst($provider).' email address must be verified before creating an account.',
            ]);
        }

        // 5. Register a new user (FIXED: Fallback to nickname if name is empty)
        $fullName = $socialUser->getName() ?? $socialUser->getNickname() ?? 'User';
        $nameParts = explode(' ', trim($fullName));
        $firstName = $nameParts[0];
        $lastName = count($nameParts) > 1 ? implode(' ', array_slice($nameParts, 1)) : '';

        $user = User::create([
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $email,
            'password' => null,
        ]);

        // email_verified_at is not mass-assignable by design.
        $user->forceFill(['email_verified_at' => now()])->save();

        $user->connectedAccounts()->create([
            'provider_name' => $provider,
            'provider_id' => $providerId,
        ]);

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    /**
     * Disconnect a provider from the authenticated user.
     */
    public function disconnect(string $provider)
    {
        $this->ensureSupportedProvider($provider);

        /** @var User $user */
        $user = Auth::user();

        /** @var ConnectedAccount|null $connectedAccount */
        $connectedAccount = $user->connectedAccounts()->where('provider_name', $provider)->first();

        if ($connectedAccount) {
            // Prevent unlinking if it's the only login method
            if (! $user->hasPassword() && $user->connectedAccounts()->count() === 1) {
                return redirect()->route('profile.edit')->withErrors([
                    'error' => 'You cannot disconnect your only connected sign-in method.',
                ]);
            }

            $connectedAccount->delete();
        }

        return redirect()->route('profile.edit')->with('status', 'account-disconnected');
    }

    /**
     * Prevent admins and banned users from logging in via customer OAuth routes.
     */
    private function denyDisallowedUser(?User $user)
    {
        if (! $user) {
            return redirect()->route('login')->withErrors([
                'error' => 'Unable to locate user account.',
            ]);
        }

        if ($user->role === 'admin') {
            return redirect()->route('login')->withErrors([
                'email' => 'Admin accounts cannot log in via the customer portal. Please use the private admin login portal.',
            ]);
        }

        if ($user->is_banned) {
            return redirect()->route('login')->withErrors([
                'email' => 'Your account has been suspended from this website. Please contact support.',
            ]);
        }

        return null;
    }

    /**
     * Confirm the OAuth provider verified the user's email address before trusting it for linking/creation.
     */
    private function isProviderEmailVerified(string $provider, \Laravel\Socialite\Two\User $socialUser): bool
    {
        $raw = $socialUser->user ?? [];

        if ($provider === 'google') {
            return filter_var($raw['email_verified'] ?? $raw['verified_email'] ?? false, FILTER_VALIDATE_BOOL);
        }

        if ($provider === 'github') {
            if (array_key_exists('email_verified', $raw) || array_key_exists('verified_email', $raw)) {
                return filter_var($raw['email_verified'] ?? $raw['verified_email'] ?? false, FILTER_VALIDATE_BOOL);
            }

            return filled($socialUser->getEmail());
        }

        return false;
    }
}

<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class SocialiteCallbackTest extends TestCase
{
    use RefreshDatabase;

    private function mockSocialiteUser(string $provider, array $attributes, array $raw = []): void
    {
        $socialUser = new SocialiteUser;
        $socialUser->id = $attributes['id'];
        $socialUser->name = $attributes['name'] ?? 'Social User';
        $socialUser->email = $attributes['email'] ?? null;
        $socialUser->setRaw($raw);

        $providerMock = Mockery::mock(Provider::class);
        $providerMock->shouldReceive('user')->once()->andReturn($socialUser);

        Socialite::shouldReceive('driver')->with($provider)->once()->andReturn($providerMock);
    }

    public function test_unverified_google_email_cannot_link_to_existing_account(): void
    {
        $user = User::factory()->create([
            'email' => 'victim@example.com',
            'email_verified_at' => null,
        ]);

        $this->mockSocialiteUser('google', [
            'id' => 'google-123',
            'email' => 'victim@example.com',
        ], ['email_verified' => false]);

        $response = $this->get(route('socialite.callback', 'google'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('error');
        $this->assertGuest();
        $this->assertDatabaseCount('connected_accounts', 0);
        $this->assertNotNull($user->fresh()->password);
    }

    public function test_verified_google_link_clears_unverified_password_and_verifies_email(): void
    {
        $user = User::factory()->create([
            'email' => 'victim@example.com',
            'email_verified_at' => null,
        ]);

        $this->mockSocialiteUser('google', [
            'id' => 'google-456',
            'email' => 'victim@example.com',
        ], ['email_verified' => true]);

        $response = $this->get(route('socialite.callback', 'google'));

        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticatedAs($user->fresh());
        $this->assertNull($user->fresh()->password);
        $this->assertNotNull($user->fresh()->email_verified_at);
        $this->assertDatabaseHas('connected_accounts', [
            'user_id' => $user->id,
            'provider_name' => 'google',
            'provider_id' => 'google-456',
        ]);
    }

    public function test_banned_user_cannot_authenticate_via_socialite(): void
    {
        $user = User::factory()->create([
            'email' => 'banned@example.com',
            'is_banned' => true,
        ]);

        $this->mockSocialiteUser('google', [
            'id' => 'google-789',
            'email' => 'banned@example.com',
        ], ['email_verified' => true]);

        $response = $this->get(route('socialite.callback', 'google'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}

<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Notifications\QueuedResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_password_link_screen_can_be_rendered(): void
    {
        $response = $this->get('/forgot-password');

        $response->assertStatus(200);
    }

    public function test_reset_password_link_can_be_requested(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $response = $this->from('/forgot-password')->post('/forgot-password', ['email' => $user->email]);

        $response
            ->assertRedirect('/forgot-password')
            ->assertSessionHas('status', __(Password::RESET_LINK_SENT));

        Notification::assertSentTo($user, QueuedResetPasswordNotification::class);
    }

    public function test_social_only_user_does_not_receive_password_reset_link_and_gets_same_response(): void
    {
        Notification::fake();

        $socialUser = User::factory()->create([
            'password' => null,
        ]);

        $response = $this->from('/forgot-password')->post('/forgot-password', ['email' => $socialUser->email]);

        $response
            ->assertRedirect('/forgot-password')
            ->assertSessionHas('status', __(Password::RESET_LINK_SENT));

        Notification::assertNothingSent();
    }

    public function test_unknown_email_gets_same_response_and_sends_no_notification(): void
    {
        Notification::fake();

        $response = $this->from('/forgot-password')->post('/forgot-password', ['email' => 'missing-user@example.com']);

        $response
            ->assertRedirect('/forgot-password')
            ->assertSessionHas('status', __(Password::RESET_LINK_SENT));

        Notification::assertNothingSent();
    }

    public function test_reset_password_screen_can_be_rendered(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, QueuedResetPasswordNotification::class, function ($notification) {
            $response = $this->get('/reset-password/'.$notification->token);

            $response->assertStatus(200);

            return true;
        });
    }

    public function test_password_can_be_reset_with_valid_token(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, QueuedResetPasswordNotification::class, function ($notification) use ($user) {
            $response = $this->post('/reset-password', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'new-secret-password',
                'password_confirmation' => 'new-secret-password',
            ]);

            $response
                ->assertSessionHasNoErrors()
                ->assertRedirect(route('login'));

            $this->assertTrue(Hash::check('new-secret-password', $user->fresh()->password));

            return true;
        });
    }

    public function test_password_reset_fails_with_invalid_token(): void
    {
        $user = User::factory()->create();
        $originalHash = $user->password;

        $response = $this->from('/reset-password/invalid-token')->post('/reset-password', [
            'token' => 'invalid-token',
            'email' => $user->email,
            'password' => 'new-secret-password',
            'password_confirmation' => 'new-secret-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertSame($originalHash, $user->fresh()->password);
    }

    public function test_password_reset_fails_with_expired_token(): void
    {
        Notification::fake();

        $user = User::factory()->create();
        $originalHash = $user->password;

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, QueuedResetPasswordNotification::class, function ($notification) use ($user, $originalHash) {
            $this->travel(65)->minutes();

            $response = $this->from('/reset-password/'.$notification->token)->post('/reset-password', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'new-secret-password',
                'password_confirmation' => 'new-secret-password',
            ]);

            $response->assertSessionHasErrors('email');
            $this->assertSame($originalHash, $user->fresh()->password);

            return true;
        });
    }

    public function test_social_only_user_cannot_complete_password_reset_even_with_token(): void
    {
        $socialUser = User::factory()->create([
            'password' => null,
        ]);

        $token = Password::broker()->createToken($socialUser);

        $response = $this->from('/reset-password/'.$token)->post('/reset-password', [
            'token' => $token,
            'email' => $socialUser->email,
            'password' => 'new-secret-password',
            'password_confirmation' => 'new-secret-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertNull($socialUser->fresh()->password);
    }

    public function test_authenticated_social_only_user_cannot_navigate_to_password_reset_routes(): void
    {
        $socialUser = User::factory()->create([
            'password' => null,
        ]);

        $this->actingAs($socialUser)
            ->get('/forgot-password')
            ->assertRedirect(route('profile.edit'));

        $this->actingAs($socialUser)
            ->get('/reset-password/some-token')
            ->assertRedirect(route('profile.edit'));

        $this->actingAs($socialUser)
            ->post('/forgot-password', ['email' => $socialUser->email])
            ->assertForbidden();

        $this->actingAs($socialUser)
            ->post('/reset-password', [
                'token' => 'some-token',
                'email' => $socialUser->email,
                'password' => 'new-secret-password',
                'password_confirmation' => 'new-secret-password',
            ])
            ->assertForbidden();
    }

    public function test_authenticated_password_user_can_open_forgot_password_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/forgot-password')
            ->assertOk();
    }
}

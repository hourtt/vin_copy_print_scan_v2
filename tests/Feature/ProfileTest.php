<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'first_name' => 'Test User first name',
                'last_name' => 'Test User last name',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Test User first name', $user->first_name);
        $this->assertSame('Test User last name', $user->last_name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_profile_phone_number_accepts_local_cambodian_format_and_stores_canonical_value(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->patch('/profile', ['phone_number' => '012 345 678'])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertSame('+85512345678', $user->refresh()->phone_number);
    }

    public function test_profile_phone_number_rejects_invalid_numbers(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from('/profile')
            ->patch('/profile', ['phone_number' => '000 123 456'])
            ->assertSessionHasErrors(['phone_number']);

        $this->assertNull($user->refresh()->phone_number);
    }

    public function test_profile_phone_number_can_be_empty(): void
    {
        $user = User::factory()->create(['phone_number' => '+85512345678']);

        $this->actingAs($user)
            ->patch('/profile', ['phone_number' => ''])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNull($user->refresh()->phone_number);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'first_name' => 'Test User first name',
                'last_name' => 'Test User last name',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertNotNull($user->fresh());
    }

    public function test_user_can_view_their_inquiries(): void
    {
        $user = User::factory()->create(['role' => 'customer']);

        $response = $this
            ->actingAs($user)
            ->get(route('profile.inquiries.index'));

        $response->assertOk();
        $response->assertSee('My Inquiries');
    }

    public function test_profile_page_shows_password_card_for_password_users_and_hides_it_for_social_only_users(): void
    {
        $passwordUser = User::factory()->create();
        $socialUser = User::factory()->create(['password' => null]);

        $passwordResponse = $this->actingAs($passwordUser)->get('/profile');
        $passwordResponse->assertOk();
        $passwordResponse->assertSee('Update Password');
        $passwordResponse->assertSee('Current Password');
        $passwordResponse->assertSee('Forgot your current password?');
        $passwordResponse->assertSee(route('password.update'), false);

        $socialResponse = $this->actingAs($socialUser)->get('/profile');
        $socialResponse->assertOk();
        $socialResponse->assertDontSee('Update Password');
        $socialResponse->assertDontSee('Current Password');
        $socialResponse->assertDontSee(route('password.update'), false);
        $socialResponse->assertSee('confirm_email', false);
    }

    public function test_social_only_user_can_delete_account_with_email_confirmation(): void
    {
        $socialUser = User::factory()->create(['password' => null]);

        $response = $this
            ->actingAs($socialUser)
            ->delete('/profile', [
                'confirm_email' => $socialUser->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($socialUser->fresh());
    }

    public function test_social_only_user_must_confirm_exact_email_to_delete_account(): void
    {
        $socialUser = User::factory()->create(['password' => null]);

        $response = $this
            ->actingAs($socialUser)
            ->from('/profile')
            ->delete('/profile', [
                'confirm_email' => 'wrong@example.com',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'confirm_email')
            ->assertRedirect('/profile');

        $this->assertNotNull($socialUser->fresh());
    }
}

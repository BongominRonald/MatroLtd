<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_password_page_renders_and_is_linked_from_login(): void
    {
        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('Send Reset Link');

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Forgot password?')
            ->assertSee(route('password.request'), false);
    }

    public function test_reset_link_is_sent_to_an_existing_user(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'buyer@example.com',
        ]);

        $response = $this->post(route('password.email'), [
            'email' => '  BUYER@EXAMPLE.COM ',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPasswordNotification::class);
    }

    public function test_unknown_email_gets_generic_response_without_sending_a_reset_link(): void
    {
        Notification::fake();

        $response = $this->post(route('password.email'), [
            'email' => 'unknown@example.com',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        Notification::assertNothingSent();
    }

    public function test_password_can_be_reset_with_a_valid_token(): void
    {
        $user = User::factory()->create([
            'email' => 'buyer@example.com',
            'password' => 'OldStrong#2026',
        ]);

        $token = Password::broker()->createToken($user);

        $response = $this->from(route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->post(route('password.update'), [
                'token' => $token,
                'email' => $user->email,
                'password' => 'NewStrong#2026',
                'password_confirmation' => 'NewStrong#2026',
            ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('toast_success');

        $this->assertTrue(Hash::check('NewStrong#2026', $user->fresh()->password));
        $this->assertGuest();
    }

    public function test_password_reset_is_rejected_with_an_invalid_token(): void
    {
        $user = User::factory()->create([
            'email' => 'buyer@example.com',
            'password' => 'OldStrong#2026',
        ]);

        $response = $this->post(route('password.update'), [
            'token' => 'invalid-token',
            'email' => $user->email,
            'password' => 'NewStrong#2026',
            'password_confirmation' => 'NewStrong#2026',
        ]);

        $response->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('OldStrong#2026', $user->fresh()->password));
    }

    public function test_password_reset_requires_a_strong_password(): void
    {
        $user = User::factory()->create([
            'email' => 'buyer@example.com',
            'password' => 'OldStrong#2026',
        ]);

        $token = Password::broker()->createToken($user);

        $response = $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'weakpass',
            'password_confirmation' => 'weakpass',
        ]);

        $response->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('OldStrong#2026', $user->fresh()->password));
    }
}

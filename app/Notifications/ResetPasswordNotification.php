<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends ResetPassword
{
    /**
     * Build the branded password reset email.
     */
    public function toMail($notifiable): MailMessage
    {
        $resetUrl = route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        return (new MailMessage)
            ->subject('Reset your BRX Agro Global password')
            ->view('emails.reset-password', [
                'resetUrl' => $resetUrl,
                'user' => $notifiable,
                'expiresInMinutes' => (int) config('auth.passwords.users.expire', 60),
            ]);
    }
}

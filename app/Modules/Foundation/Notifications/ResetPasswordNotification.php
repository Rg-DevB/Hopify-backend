<?php

declare(strict_types=1);

namespace App\Modules\Foundation\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Password reset email for the API: the action link points to
 * the frontend reset page (FRONTEND_URL), carrying the token,
 * the email and the clinic slug so the frontend can call the
 * tenant API.
 */
class ResetPasswordNotification extends Notification
{
    public function __construct(public string $token)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = rtrim((string) config('app.frontend_url'), '/')
            . '/reset-password?token=' . $this->token
            . '&email=' . urlencode($notifiable->getEmailForPasswordReset())
            . '&clinic=' . tenant('slug');

        $expire = config('auth.passwords.users.expire', 60);

        return (new MailMessage)
            ->subject('Reset your Hopify password')
            ->line('You are receiving this email because we received a password reset request for your account.')
            ->action('Reset Password', $url)
            ->line("This password reset link will expire in {$expire} minutes.")
            ->line('If you did not request a password reset, no further action is required.');
    }
}

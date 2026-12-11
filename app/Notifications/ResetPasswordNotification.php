<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    /**
     * Token untuk mereset password pengguna.
     */
    public function __construct(
        public string $token
    ) {}

    /**
     * Tentukan channel pengiriman notifikasi.
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Susun email reset password FEST.TECH.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        return (new MailMessage)
            ->subject('Reset Password Akun FEST.TECH')
            ->view('emails.auth.reset-password', [
                'user' => $notifiable,
                'url' => $url,
                'count' => config('auth.passwords.users.expire'),
            ]);
    }
}

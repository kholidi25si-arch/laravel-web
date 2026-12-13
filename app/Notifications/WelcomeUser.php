<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Password;

class WelcomeUser extends Notification
{
    use Queueable;

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        // Token disimpan di tabel password_reset_tokens (berlaku 60 menit)
        $url = route('password.reset', [
            'token' => Password::createToken($notifiable),
            'email' => $notifiable->email,
        ]);

        return (new MailMessage)
            ->subject('Selamat Datang, ' . $notifiable->name . '!')
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Akun Anda berhasil dibuat pada Sistem Klinik Hewan.')
            ->line('Nama: ' . $notifiable->name)
            ->line('Username: ' . $notifiable->username)
            ->line('Email: ' . $notifiable->email)
            ->action('Reset Password', $url)
            ->line('Link ini berlaku selama 60 menit.')
            ->salutation('Salam, Sistem Management');
    }
}

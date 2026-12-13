<?php

namespace App\Notifications;

use App\Models\PasienHewan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PasienRawatInap extends Notification
{
    use Queueable;

    public function __construct(public PasienHewan $pasien)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Informasi Rawat Inap: ' . $this->pasien->nama_hewan)
            ->greeting('Halo, ' . $this->pasien->nama_pemilik . '!')
            ->line('Hewan peliharaan Anda saat ini menjalani rawat inap di klinik kami.')
            ->line('Nama Hewan: ' . $this->pasien->nama_hewan)
            ->line('Jenis Hewan: ' . $this->pasien->jenis_hewan)
            ->line('Status: ' . $this->pasien->status)
            ->line('Silakan hubungi klinik untuk informasi perkembangan kondisinya.')
            ->salutation('Salam, Sistem Management');
    }
}

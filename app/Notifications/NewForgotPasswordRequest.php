<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\ForgotPasswordRequest;

class NewForgotPasswordRequest extends Notification
{
    use Queueable;

    protected $forgotPasswordRequest;

    /**
     * Create a new notification instance.
     */
    public function __construct(ForgotPasswordRequest $forgotPasswordRequest)
    {
        $this->forgotPasswordRequest = $forgotPasswordRequest;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $user = \App\Models\User::find($this->forgotPasswordRequest->user_id);
        
        // If user is not found or password is not available, set default values
        $actualPassword = $user ? $user->password : 'User tidak ditemukan';
        $passwordMatch = $user ? \Hash::check($this->forgotPasswordRequest->password_terakhir, $user->password) : false;
        $passwordStatus = $passwordMatch ? 'Sesuai' : 'Tidak Sesuai';
        
        return (new MailMessage)
            ->subject('Notifikasi Permintaan Reset Password Baru')
            ->greeting('Halo Admin,')
            ->line('Ada permintaan reset password baru yang membutuhkan verifikasi KTP:')
            ->line('')
            ->line('Detail Permintaan:')
            ->line('NIK: ' . $this->forgotPasswordRequest->nik)
            ->line('Nama Lengkap: ' . $this->forgotPasswordRequest->nama_lengkap)
            ->line('Nomor Telepon: ' . $this->forgotPasswordRequest->nomor_telepon)
            ->line('')
            ->line('Foto KTP: ' . ($this->forgotPasswordRequest->ktp_url ? 'Tersedia' : 'Tidak tersedia'))
            ->line('')
            ->line('Keterangan: ' . $this->forgotPasswordRequest->keterangan)
            ->line('')
            ->action('Lihat Detail', url('/filament/resources/forgot-password-requests/' . $this->forgotPasswordRequest->id))
            ->line('Harap verifikasi KTP sebelum melakukan reset password.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'nik' => $this->forgotPasswordRequest->nik,
            'nama_lengkap' => $this->forgotPasswordRequest->nama_lengkap,
            'nomor_telepon' => $this->forgotPasswordRequest->nomor_telepon,
            'status' => $this->forgotPasswordRequest->status,
        ];
    }
}

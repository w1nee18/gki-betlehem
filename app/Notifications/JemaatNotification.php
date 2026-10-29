<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * Notifikasi yang dikirim kepada akun Jemaat ketika sekretaris
 * memberikan respons terhadap pengajuan yang dibuat oleh jemaat tersebut.
 *
 * Contoh penggunaan:
 *   $jemaat->user->notify(new JemaatNotification(
 *       title:   'Permohonan Surat Keterangan',
 *       message: 'Permohonan surat Anda telah disetujui.',
 *       icon:    '📋',
 *       url:     route('jemaat.surat-keterangan.index'),
 *   ));
 */
class JemaatNotification extends Notification
{
    use Queueable;

    public string $title;
    public string $message;
    public string $icon;
    public string $url;

    /**
     * @param string $title   Judul notifikasi yang ditampilkan kepada jemaat.
     * @param string $message Pesan detail berisi ringkasan respons sekretaris.
     * @param string $icon    Emoji ikon, misal "📋", "👤", "📜".
     * @param string $url     URL ke halaman yang relevan di sisi jemaat.
     */
    public function __construct(
        string $title,
        string $message,
        string $icon = '🔔',
        string $url  = ''
    ) {
        $this->title   = $title;
        $this->message = $message;
        $this->icon    = $icon;
        $this->url     = $url;
    }

    /**
     * Gunakan channel database (tabel notifications yang sudah ada).
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Data yang disimpan ke kolom `data` di tabel notifications.
     * Struktur sama dengan AdminNotification agar komponen
     * notification-dropdown dapat menampilkannya secara seragam.
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'title'   => $this->title,
            'message' => $this->message,
            'icon'    => $this->icon,
            'url'     => $this->url ?: route('admin.dashboard'),
        ];
    }
}

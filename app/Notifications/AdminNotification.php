<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AdminNotification extends Notification
{
    use Queueable;

    public string $title;
    public string $message;
    public string $icon;
    public string $url;

    /**
     * @param string $title   Judul notifikasi, misal: "Konten Berhasil Ditambahkan"
     * @param string $message Pesan detail notifikasi
     * @param string $icon    Icon emoji, misal: "📄", "⛪", "👤", "📂"
     * @param string $url     URL tujuan saat notifikasi diklik
     */
    public function __construct(string $title, string $message, string $icon = '🔔', string $url = '')
    {
        $this->title   = $title;
        $this->message = $message;
        $this->icon    = $icon;
        $this->url     = $url ?: route('admin.dashboard');
    }

    /**
     * Gunakan channel database (notifications table).
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Data yang disimpan ke kolom `data` di tabel notifications.
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'title'   => $this->title,
            'message' => $this->message,
            'icon'    => $this->icon,
            'url'     => $this->url,
        ];
    }
}

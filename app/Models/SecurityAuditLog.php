<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class SecurityAuditLog extends Model
{
    protected $table = 'security_audit_logs';

    protected $fillable = [
        'id_user',
        'event',
        'severity',
        'ip_address',
        'user_agent',
        'url',
        'context',
    ];

    protected function casts(): array
    {
        return [
            'context' => 'array',
        ];
    }

    public static function record(string $event, string $severity = 'info', array $context = [], ?int $userId = null): void
    {
        try {
            self::create([
                'id_user'    => $userId ?? Auth::id(),
                'event'      => $event,
                'severity'   => $severity,
                'ip_address' => Request::ip(),
                'user_agent' => substr((string) Request::userAgent(), 0, 500),
                'url'        => substr((string) Request::fullUrl(), 0, 255),
                'context'    => $context,
            ]);
        } catch (\Throwable $e) {
            // Jangan gagalkan transaksi utama jika log audit gagal menulis
        }
    }
}

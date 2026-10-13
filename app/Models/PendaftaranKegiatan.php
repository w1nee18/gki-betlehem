<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PendaftaranKegiatan extends Model
{
    use HasFactory;

    protected $table = 'pendaftaran_kegiatan';

    protected $fillable = [
        'id_kegiatan',
        'id_jemaat',
        'tanggal_daftar',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_daftar' => 'date',
        ];
    }

    /** Kegiatan yang didaftari */
    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class, 'id_kegiatan');
    }

    /** Jemaat yang mendaftar */
    public function jemaat(): BelongsTo
    {
        return $this->belongsTo(Jemaat::class, 'id_jemaat');
    }
}

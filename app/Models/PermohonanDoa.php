<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermohonanDoa extends Model
{
    use HasFactory;

    protected $table = 'permohonan_doa';

    protected $fillable = [
        'id_jemaat',
        'is_anonim',
        'kategori',
        'isi_permohonan',
        'status',
        'is_publik',
        'tanggal_pengajuan',
    ];

    protected function casts(): array
    {
        return [
            'is_anonim'        => 'boolean',
            'is_publik'        => 'boolean',
            'tanggal_pengajuan' => 'datetime',
        ];
    }

    /** Jemaat yang mengajukan (nullable jika anonim) */
    public function jemaat(): BelongsTo
    {
        return $this->belongsTo(Jemaat::class, 'id_jemaat');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratKeterangan extends Model
{
    use HasFactory;

    protected $table = 'surat_keterangan';

    protected $fillable = [
        'id_jemaat',
        'id_user',
        'jenis_surat',
        'nomor_surat',
        'tanggal_pengajuan',
        'tanggal_terbit',
        'tujuan_gereja',
        'asal_gereja',
        'keterangan',
        'status',
        'catatan_verifikasi',
        'berkas_surat',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pengajuan' => 'date',
            'tanggal_terbit'    => 'date',
        ];
    }

    /** Jemaat yang mengajukan surat */
    public function jemaat(): BelongsTo
    {
        return $this->belongsTo(Jemaat::class, 'id_jemaat');
    }

    /** Sekretaris yang memproses surat */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}

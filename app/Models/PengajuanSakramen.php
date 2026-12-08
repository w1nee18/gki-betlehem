<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PengajuanSakramen extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_sakramen';

    protected $fillable = [
        'id_jemaat',
        'id_user',
        'jenis_sakramen',
        'tanggal_pengajuan',
        'tanggal_pelaksanaan',
        'tempat',
        'detail_data',
        'dokumen_lampiran',
        'status',
        'catatan_verifikasi',
        'nomor_sertifikat',
        'berkas_resmi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pengajuan'   => 'date',
            'tanggal_pelaksanaan' => 'date',
        ];
    }

    /** Jemaat yang mengajukan */
    public function jemaat(): BelongsTo
    {
        return $this->belongsTo(Jemaat::class, 'id_jemaat');
    }

    /** Sekretaris/verifikator pengajuan ini */
    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    /** Detail pernikahan (jika jenis = Pernikahan) */
    public function detailPernikahan(): HasOne
    {
        return $this->hasOne(DetailPernikahan::class, 'id_pengajuan');
    }

    /** Detail pemakaman (jika jenis = Pemakaman) */
    public function detailPemakaman(): HasOne
    {
        return $this->hasOne(DetailPemakaman::class, 'id_pengajuan');
    }

    protected $casts = [
        'detail_data'      => 'array',
        'dokumen_lampiran' => 'array',
    ];
}

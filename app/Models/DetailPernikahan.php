<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPernikahan extends Model
{
    use HasFactory;

    protected $table = 'detail_pernikahan';

    protected $fillable = [
        'id_pengajuan',
        'nama_pasangan',
        'nik_pasangan',
        'alamat_pasangan',
    ];

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(PengajuanSakramen::class, 'id_pengajuan');
    }
}

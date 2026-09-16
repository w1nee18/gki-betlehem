<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPemakaman extends Model
{
    use HasFactory;

    protected $table = 'detail_pemakaman';

    protected $fillable = [
        'id_pengajuan',
        'nama_almarhum',
        'tanggal_wafat',
        'tempat_pemakaman',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_wafat' => 'date',
        ];
    }

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(PengajuanSakramen::class, 'id_pengajuan');
    }
}

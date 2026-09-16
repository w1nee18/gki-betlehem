<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Keuangan extends Model
{
    use HasFactory;

    protected $table = 'keuangan';

    protected $fillable = [
        'id_user',
        'id_kategori_keuangan',
        'jenis_transaksi',
        'jumlah',
        'tanggal_transaksi',
        'keterangan',
        'bukti_transaksi',
    ];

    protected function casts(): array
    {
        return [
            'jumlah'             => 'decimal:2',
            'tanggal_transaksi'  => 'date',
        ];
    }

    /** Bendahara yang mencatat transaksi ini */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    /** Kategori keuangan transaksi ini */
    public function kategoriKeuangan(): BelongsTo
    {
        return $this->belongsTo(KategoriKeuangan::class, 'id_kategori_keuangan');
    }
}

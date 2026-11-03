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
        'id_kebaktian',
        'jenis_transaksi',
        'jumlah',
        'tanggal_transaksi',
        'keterangan',
        'bukti_transaksi',
    ];

    protected static function booted(): void
    {
        static::saving(function (Keuangan $keuangan) {
            if ($keuangan->id_kategori_keuangan) {
                $kategori = $keuangan->kategoriKeuangan ?: KategoriKeuangan::find($keuangan->id_kategori_keuangan);
                if ($kategori) {
                    $keuangan->jenis_transaksi = $kategori->jenis;
                }
            }
        });
    }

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

    /** Kebaktian yang terkait dengan persembahan transaksi ini (opsional) */
    public function kebaktian(): BelongsTo
    {
        return $this->belongsTo(Kebaktian::class, 'id_kebaktian');
    }
}

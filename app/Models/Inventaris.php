<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inventaris extends Model
{
    use HasFactory;

    protected $table = 'inventaris';

    protected $fillable = [
        'id_kategori_inventaris',
        'id_user',
        'nama_barang',
        'jumlah',
        'kondisi',
        'lokasi',
        'tanggal_perolehan',
        'foto',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_perolehan' => 'date',
            'jumlah'            => 'integer',
        ];
    }

    /** Kategori inventaris barang ini */
    public function kategoriInventaris(): BelongsTo
    {
        return $this->belongsTo(KategoriInventaris::class, 'id_kategori_inventaris');
    }

    /** Admin yang mencatat inventaris ini */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}

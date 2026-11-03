<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriKeuangan extends Model
{
    use HasFactory;

    protected $table = 'kategori_keuangan';

    protected $fillable = [
        'nama_kategori',
        'jenis',
        'is_persembahan',
        'deskripsi',
    ];

    protected function casts(): array
    {
        return [
            'is_persembahan' => 'boolean',
        ];
    }

    public function keuangan(): HasMany
    {
        return $this->hasMany(Keuangan::class, 'id_kategori_keuangan');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sektor extends Model
{
    use HasFactory;

    protected $table = 'sektor';

    protected $fillable = [
        'nama_wilayah',
        'kategori_wilayah',
        'deskripsi',
        'id_phmj',
    ];

    public function koordinator(): BelongsTo
    {
        return $this->belongsTo(Phmj::class, 'id_phmj');
    }

    public function jemaat(): HasMany
    {
        return $this->hasMany(Jemaat::class, 'id_sektor');
    }

    public function kebaktian(): HasMany
    {
        return $this->hasMany(Kebaktian::class, 'id_sektor');
    }
}

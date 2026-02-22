<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Kebaktian extends Model
{
    use HasFactory;

    protected $table = 'kebaktian';

    protected $fillable = [
        'id_user',
        'tanggal_kebaktian',
        'deskripsi',
        'tempat_kebaktian',
        'sektor',
        'id_kategorial',
    ];


    protected function casts(): array
    {
        return [
            'tanggal_kebaktian' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function kategorial(): BelongsTo
    {
        return $this->belongsTo(Kategorial::class, 'id_kategorial');
    }

    public function detail(): HasOne
    {
        return $this->hasOne(KebaktianDetail::class, 'id_kebaktian');
    }

    public function petugasKebaktian(): HasMany
    {
        return $this->hasMany(PetugasKebaktian::class, 'id_kebaktian');
    }
}
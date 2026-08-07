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
        'id_sektor',
        'id_jemaat',
        'jenis_kebaktian',
        'tanggal_kebaktian',
        'deskripsi',
        'tempat_kebaktian',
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

    /** Sektor/wilayah pelayanan (sesuai ERD FK3) */
    public function sektor(): BelongsTo
    {
        return $this->belongsTo(Sektor::class, 'id_sektor');
    }

    /** Jemaat tuan rumah kebaktian (sesuai ERD FK4) */
    public function jemaatTuanRumah(): BelongsTo
    {
        return $this->belongsTo(Jemaat::class, 'id_jemaat');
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
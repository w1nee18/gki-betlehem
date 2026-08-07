<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Phmj extends Model
{
    use HasFactory;

    protected $table = 'phmj';

    protected $fillable = [
        'id_jemaat',
        'nama',
        'id_phmj_jabatan',
        'periode_mulai',
        'periode_selesai',
        'deskripsi',
        'foto',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'periode_mulai' => 'date',
            'periode_selesai' => 'date',
        ];
    }

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(PhmjJabatan::class, 'id_phmj_jabatan');
    }

    /** Jemaat yang menjadi pelayan gereja (sesuai ERD FK2) */
    public function jemaat(): BelongsTo
    {
        return $this->belongsTo(Jemaat::class, 'id_jemaat');
    }

    public function petugasKebaktian(): HasMany
    {
        return $this->hasMany(PetugasKebaktian::class, 'id_phmj');
    }
}
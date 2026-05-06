<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PetugasKebaktian extends Model
{
    use HasFactory;

    protected $table = 'petugas_kebaktian';

    protected $fillable = [
        'id_kebaktian',
        'id_phmj',
        'nama_petugas',
        'pelayanan',
    ];

    public function kebaktian(): BelongsTo
    {
        return $this->belongsTo(Kebaktian::class, 'id_kebaktian');
    }

    public function phmj(): BelongsTo
    {
        return $this->belongsTo(Phmj::class, 'id_phmj');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategorial extends Model
{
    use HasFactory;


    protected $table = 'kategorial';

    protected $fillable = [
        'nama_kategorial',
        'deskripsi',
        'foto',
    ];

    public function kebaktian(): HasMany
    {
        return $this->hasMany(Kebaktian::class, 'id_kategorial');
    }
}
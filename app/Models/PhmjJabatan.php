<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PhmjJabatan extends Model
{
    use HasFactory;

    protected $table = 'phmj_jabatan';

    protected $fillable = [
        'nama_jabatan',
        'deskripsi',
    ];

    public function phmj(): HasMany
    {
        return $this->hasMany(Phmj::class, 'id_phmj_jabatan');
    }
}
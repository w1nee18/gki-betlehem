<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Konten extends Model
{
    use HasFactory;

    protected $table = 'konten';

    protected $fillable = [
        'id_user',
        'jenis_konten',
        'judul_konten',
        'deskripsi',
        'tanggal_konten',
        'dokumen',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_konten' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
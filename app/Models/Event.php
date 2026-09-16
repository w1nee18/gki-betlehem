<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    protected $table = 'events';

    protected $fillable = [
        'id_user',
        'nama_event',
        'deskripsi',
        'tanggal_mulai',
        'tanggal_selesai',
        'tempat',
        'kuota',
        'foto',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai'    => 'datetime',
            'tanggal_selesai'  => 'datetime',
            'kuota'            => 'integer',
        ];
    }

    /** User (sekretaris) yang membuat event */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    /** Daftar pendaftaran event ini */
    public function pendaftaranEvent(): HasMany
    {
        return $this->hasMany(PendaftaranEvent::class, 'id_event');
    }
}

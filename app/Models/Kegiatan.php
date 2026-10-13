<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kegiatan extends Model
{
    use HasFactory;

    protected $table = 'kegiatan';

    protected $fillable = [
        'id_user',
        'nama_kegiatan',
        'deskripsi',
        'tanggal_mulai',
        'tanggal_selesai',
        'tempat',
        'kuota',
        'status',
        'poster',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai'   => 'date',
            'tanggal_selesai' => 'date',
        ];
    }

    /** User yang membuat kegiatan */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    /** Daftar pendaftaran kegiatan ini */
    public function pendaftaran(): HasMany
    {
        return $this->hasMany(PendaftaranKegiatan::class, 'id_kegiatan');
    }

    /** Hitung jumlah peserta yang terdaftar */
    public function jumlahPeserta(): int
    {
        return $this->pendaftaran()->where('status', 'Terdaftar')->count();
    }

    /** Cek apakah kuota masih tersedia */
    public function kuotaTersedia(): bool
    {
        if (is_null($this->kuota)) {
            return true; // tanpa batas kuota
        }

        return $this->jumlahPeserta() < $this->kuota;
    }
}

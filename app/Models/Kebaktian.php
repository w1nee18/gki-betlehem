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
        'nama_kebaktian',
        'jenis_kebaktian',
        'status',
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

    public function scopeSelesai($query)
    {
        return $query->where('status', 'Selesai');
    }

    public function getJudulAttribute(): string
    {
        if (!empty($this->nama_kebaktian) && !str_starts_with($this->nama_kebaktian, 'Kebaktian adalah')) {
            return $this->nama_kebaktian;
        }

        if (!empty($this->jenis_kebaktian)) {
            return $this->jenis_kebaktian;
        }

        if ($this->kategorial) {
            return 'Ibadah ' . $this->kategorial->nama_kategorial;
        }

        return 'Kebaktian Jemaat';
    }

    public function getTotalPersembahanAttribute(): float
    {
        $fromKeuangan = (float) $this->keuangan()->sum('jumlah');
        if ($fromKeuangan > 0) {
            return $fromKeuangan;
        }

        return (float) ($this->detail?->persembahan ?? 0);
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

    public function keuangan(): HasMany
    {
        return $this->hasMany(Keuangan::class, 'id_kebaktian');
    }

    public function petugasKebaktian(): HasMany
    {
        return $this->hasMany(PetugasKebaktian::class, 'id_kebaktian');
    }
}
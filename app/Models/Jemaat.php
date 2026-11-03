<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jemaat extends Model
{
    use HasFactory;

    protected $table = 'jemaat';

    protected $fillable = [
        'id_sektor',
        'id_user',
        'nik',
        'nama',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'no_tlp',
        'email',
        'foto',
        'status_perkawinan',
        'status_keanggotaan',
        'status_akun',
        'catatan_verifikasi',
        'tanggal_bergabung',
        'status_baptis',
        'tanggal_baptis',
        'tindak_lanjut_baptis',
        'status_sidi',
        'tanggal_sidi',
        'tindak_lanjut_sidi',
        'berkas_baptis',
        'berkas_sidi',
        'pekerjaan',
        'pendidikan_terakhir',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir'    => 'date',
            'tanggal_baptis'   => 'date',
            'tindak_lanjut_baptis' => 'date',
            'tanggal_sidi'     => 'date',
            'tindak_lanjut_sidi'   => 'date',
            'tanggal_bergabung'=> 'date',
            'status_baptis'    => 'boolean',
            'status_sidi'      => 'boolean',
        ];
    }

    public function sektor(): BelongsTo
    {
        return $this->belongsTo(Sektor::class, 'id_sektor');
    }

    /** Akun login yang terhubung ke jemaat ini */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    /** Pelayan gereja yang berasal dari jemaat ini */
    public function pelayanGereja(): HasMany
    {
        return $this->hasMany(Phmj::class, 'id_jemaat');
    }

    /** Kebaktian di mana jemaat ini menjadi tuan rumah */
    public function kebaktianTuanRumah(): HasMany
    {
        return $this->hasMany(Kebaktian::class, 'id_jemaat');
    }

    /** Pengajuan sakramen milik jemaat ini */
    public function pengajuanSakramen(): HasMany
    {
        return $this->hasMany(PengajuanSakramen::class, 'id_jemaat');
    }

    /** Surat keterangan milik jemaat ini */
    public function suratKeterangan(): HasMany
    {
        return $this->hasMany(SuratKeterangan::class, 'id_jemaat');
    }

    /** Pendaftaran kegiatan milik jemaat ini */
    public function pendaftaranKegiatan(): HasMany
    {
        return $this->hasMany(PendaftaranKegiatan::class, 'id_jemaat');
    }
}

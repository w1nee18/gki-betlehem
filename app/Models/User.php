<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';
    
    protected $with = ['role'];

    protected $fillable = [
        'id_role',
        'nama',
        'username',
        'password',
        'email',
        'no_hp',
        'alamat',
        'jenis_kelamin',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'id_role');
    }

    public function konten(): HasMany
    {
        return $this->hasMany(Konten::class, 'id_user');
    }

    public function kebaktian(): HasMany
    {
        return $this->hasMany(Kebaktian::class, 'id_user');
    }

    /** Data jemaat yang terhubung ke akun ini */
    public function jemaat(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Jemaat::class, 'id_user');
    }
}
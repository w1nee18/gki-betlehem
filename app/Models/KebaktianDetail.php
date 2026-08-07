<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KebaktianDetail extends Model
{
    use HasFactory;

    protected $table = 'kebaktian_detail';

    protected $fillable = [
        'id_kebaktian',
        'total_jemaat',
        'jumlah_pria',
        'jumlah_wanita',
        'jumlah_anak',
        'persembahan',
    ];

    protected function casts(): array
    {
        return [
            'total_jemaat'  => 'integer',
            'jumlah_pria'   => 'integer',
            'jumlah_wanita' => 'integer',
            'jumlah_anak'   => 'integer',
            'persembahan'   => 'decimal:2',
        ];
    }

    public function kebaktian(): BelongsTo
    {
        return $this->belongsTo(Kebaktian::class, 'id_kebaktian');
    }
}
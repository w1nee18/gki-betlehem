<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MigrationLog extends Model
{
    protected $table = 'migration_logs';

    protected $fillable = [
        'id_user',
        'modul',
        'nama_modul',
        'mode',
        'nama_file',
        'file_sumber',
        'file_error',
        'total_baris',
        'jumlah_sukses',
        'jumlah_gagal',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}

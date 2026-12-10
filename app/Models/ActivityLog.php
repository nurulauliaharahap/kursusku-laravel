<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    /**
     * Nama tabel database.
     */
    protected $table = 'activity_logs';

    /**
     * Kolom yang boleh diisi.
     */
    protected $fillable = [
        'user_id',
        'user_name',
        'role',
        'action',
        'module',
        'record_id',
        'description',
        'ip_address',
    ];

    /**
     * Tipe data atribut.
     */
    protected $casts = [
        'user_id' => 'integer',
        'record_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relasi ke tabel users.
     * Satu aktivitas dimiliki oleh satu pengguna.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
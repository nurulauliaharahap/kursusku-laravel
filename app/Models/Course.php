<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Course extends Model
{
    /**
     * Kolom yang boleh diisi secara mass assignment.
     */
    protected $fillable = [
        'code',
        'name',
        'description',
        'fee',
        'quota',
        'start_date',
        'status',
        'cover_image',
        'video_path',
    ];

    /**
     * Konversi tipe data.
     */
    protected $casts = [
        'start_date' => 'date',
        'fee' => 'integer',
        'quota' => 'integer',
    ];

    /**
     * Relasi Course ke Enrollment.
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Relasi Course ke Participant.
     */
    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(
            Participant::class,
            'enrollments'
        )
        ->withPivot('status')
        ->withTimestamps();
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

class Participant extends Model
{
    /**
     * Kolom yang boleh diisi.
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'photo',
    ];

    /**
     * Relasi Participant ke Enrollment.
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Relasi Participant ke Course.
     */
    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'enrollments')
            ->withPivot('status')
            ->withTimestamps();
    }

    /**
     * Mendapatkan alamat foto peserta.
     */
    public function getPhotoUrlAttribute(): string
    {
        // Jika peserta memiliki foto dan file tersedia
        if (
            $this->photo &&
            Storage::disk('public')->exists($this->photo)
        ) {
            return asset('storage/' . $this->photo);
        }

        // Jika tidak memiliki foto, gunakan avatar default
        return asset('img/default-avatar.png');
    }
}
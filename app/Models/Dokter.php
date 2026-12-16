<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

#[Guarded([])]
class Dokter extends Model
{

    /** @use HasFactory<\Database\Factories\DokterFactory> */
    use HasFactory, Notifiable;

    protected $with = ['poli', 'schedule'];

    /* public function getRouteKeyName(): string
    {
        return 'username';
    } */

    // Pisah nama depan dan belakang menggunakan Accessor
    protected function firstName(): Attribute
    {
        return Attribute::make(
            get: fn() => explode(' ', trim($this->user->name))[0] ?? ''
        );
    }

    protected function lastName(): Attribute
    {
        return Attribute::make(
            get: function () {
                $parts = explode(' ', trim($this->user->name));
                return count($parts) > 1 ? implode(' ', array_slice($parts, 1)) : '';
            }
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poli::class);
    }

    public function schedule(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function registration(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function medicalRecords(): HasMany
    {
        return $this->hasMany(MedicalRecord::class);
    }
}

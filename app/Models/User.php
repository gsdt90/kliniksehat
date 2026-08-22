<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Attribute as GlobalAttribute;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Casts\Attribute;

// #[Fillable(['role_id', 'name', 'email', 'password'])]
#[Guarded([])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */

    protected $with = ['role', 'dokter'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'created_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Pisah nama depan dan belakang menggunakan Accessor
    protected function firstName(): Attribute
    {
        return Attribute::make(
            get: fn() => explode(' ', trim($this->name))[0] ?? ''
        );
    }

    protected function lastName(): Attribute
    {
        return Attribute::make(
            get: function () {
                $parts = explode(' ', trim($this->name));
                return count($parts) > 1 ? implode(' ', array_slice($parts, 1)) : '';
            }
        );
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function dokter(): HasOne
    {
        return $this->hasOne(Dokter::class);
    }

    public function getRouteKeyName(): string
    {
        return 'username';
    }
}

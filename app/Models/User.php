<?php

namespace App\Models;


// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['role_id', 'nip', 'username', 'name', 'email', 'password'])]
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

    public function patient(): HasMany
    {
        return $this->hasMany(Patient::class);
    }

    public function getRouteKeyName(): string
    {
        return 'username';
    }

    /**
     * Scope a query to only include popular users.
     */
    protected function scopeFilter(Builder $query, array $filters): void
    {
        $query->when($filters['search'] ?? false, function ($query, $search) {
            return $query->where('name', 'like', '%' . $search . '%');
        });

        $query->when(
            $filters['role'] ?? false,
            fn($query, $role) =>
            $query->whereHas('role', fn($query) => $query->where('name', $role))
        );
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['created_by', 'nik', 'name', 'email', 'address', 'birth_date', 'gender', 'phone', 'blood_type'])]
#[RouteKey('uuid')]
class Patient extends Model
{
    /** @use HasFactory<\Database\Factories\PatientFactory> */
    use HasFactory;
    use HasUuids;

    protected $with = ['create_by'];

    public function create_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function medicalRecords(): HasMany
    {
        return $this->hasMany(MedicalRecord::class);
    }


    /**
     * Scope a query to only include popular users.
     */
    protected function scopeFilter(Builder $query, array $filters): void
    {
        $query->when($filters['search'] ?? false, function ($query, $search) {
            return $query->where('nik', 'like', '%' . $search . '%')
                ->orWhere('name', 'like', '%' . $search . '%')
                ->orWhere('phone', 'like', '%' . $search . '%');
        });
    }

    /**
     * Accessor for initials name.
     */
    public function initials(): Attribute
    {
        return Attribute::get(function () {
            if (empty($this->name)) return '';

            preg_match_all('/\b\w/', $this->name, $matches);
            $limitedMatches = array_slice($matches[0], 0, 2);
            return strtoupper(implode('', $limitedMatches));
        });
    }

    public function uniqueIds(): array
    {
        return ['uuid'];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Query\Builder;

#[Guarded([])]
class Registration extends Model
{
    /** @use HasFactory<\Database\Factories\RegistrationFactory> */
    use HasFactory;

    protected $with = ['patient', 'dokter', 'poli'];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class);
    }
    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poli::class);
    }

    protected function scopeFilter(Builder $query): void
    {
        $query->when($filters['search'] ?? false, function ($query, $search) {
            $query->where('nik', 'like', '%' . $search . '%')
                ->orWhere('name', 'like', '%' . $search . '%')
                ->orWhere('phone', 'like', '%' . $search . '%');
        });
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'name';
    }
}

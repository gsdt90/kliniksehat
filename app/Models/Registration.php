<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Query\Builder;

#[Guarded([])]
class Registration extends Model
{
    /** @use HasFactory<\Database\Factories\RegistrationFactory> */
    use HasFactory;
    use HasUuids;

    protected $with = ['patient', 'dokter', 'poli', 'reg_by'];
    protected $casts = [
        'registration_date' => 'date',
        'registration_time' => 'datetime',
    ];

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
    public function reg_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function medicalRecord(): HasOne
    {
        return $this->hasOne(MedicalRecord::class);
    }

    protected function scopeFilter(Builder $query): void
    {
        $query->when($filters['search'] ?? false, function ($query, $search) {
            $query->where('nik', 'like', '%' . $search . '%')
                ->orWhere('name', 'like', '%' . $search . '%')
                ->orWhere('phone', 'like', '%' . $search . '%');
        });
    }

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    /**
     * Format queue number dengan accessor.
     */
    protected function queueNumber(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->poli->prefix . '-' . str_pad($this->attributes['queue_number'], 3, '0', STR_PAD_LEFT)
        );
    }

    /**
     * Status color dengan accessor.
     */
    protected function statusColor(): Attribute
    {
        return Attribute::get(fn() => match ($this->status) {
            'belum_checkin' => 'text-bg-warning',
            'menunggu' => 'text-bg-secondary',
            'diperiksa' => 'text-bg-primary',
            'selesai' => 'text-bg-success'
        });
    }
}

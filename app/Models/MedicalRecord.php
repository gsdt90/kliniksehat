<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['record_number', 'patient_id', 'dokter_id', 'registration_id', 'diagnose', 'prescription', 'note'])]
class MedicalRecord extends Model
{
    /** @use HasFactory<\Database\Factories\MedicalRecordsFactory> */
    use HasFactory;

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class);
    }

    /**
     * Get the route key for the model.
     */
    /* public function getRouteKeyName(): string
    {
        return 'record_number';
    } */
}

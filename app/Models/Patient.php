<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// #[Fillable('nik', 'name', 'birt_date', 'gender', 'address', 'phone', 'blood_type')]
#[Guarded([])]
class Patient extends Model
{
    /** @use HasFactory<\Database\Factories\PatientFactory> */
    use HasFactory;

    public function create(): BelongsTo
    {
        return $this->belongsTo(User::class, 'create_by');
    }
}

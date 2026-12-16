<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['record_number', 'patien_id', 'dokter_id', 'registration_id', 'diagnose', 'prescription', 'note'])]
class MedicalRecords extends Model
{
    /** @use HasFactory<\Database\Factories\MedicalRecordsFactory> */
    use HasFactory;
}

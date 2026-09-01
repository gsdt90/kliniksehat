<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// #[Fillable('nik', 'name', 'birt_date', 'gender', 'address', 'phone', 'blood_type')]
#[Guarded([])]
class Patien extends Model
{
    /** @use HasFactory<\Database\Factories\PatiensFactory> */
    use HasFactory;
}

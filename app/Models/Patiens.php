<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable('nik', 'name', 'birt_date', 'gender', 'address', 'phone', 'blood_type')]
class Patiens extends Model
{
    /** @use HasFactory<\Database\Factories\PatiensFactory> */
    use HasFactory;
}

<?php

namespace App\Models;

use App\Models\Dokter;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

#[Fillable(['poli_name'])]
class Poli extends Model
{
    /** @use HasFactory<\Database\Factories\PoliFactory> */
    use HasFactory, Notifiable;

    public function dokter(): HasMany
    {
        return $this->hasMany(Dokter::class);
    }
}

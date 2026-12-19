<?php

namespace App\Models;

use App\Models\Dokter;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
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

    public function registration(): HasMany
    {
        return $this->hasMany(Registration::class, 'poli_id');
    }

    protected function scopeFilter(Builder $query, array $filters): void
    {
        $query->when(
            $filters['poli'] ?? false,
            fn($query, $poli) => $query->whereHas(
                'poli',
                fn($query) => $query->where('poli_name', $poli)
            )
        );
    }
}

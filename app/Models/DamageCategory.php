<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DamageCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
    ];

    public function symptoms(): HasMany
    {
        return $this->hasMany(Symptom::class);
    }

    public function diagnoses(): HasMany
    {
        return $this->hasMany(Diagnosis::class);
    }

    public function repairComponents(): HasMany
    {
        return $this->hasMany(RepairComponent::class);
    }

    public function repairGuides(): HasMany
    {
        return $this->hasMany(RepairGuide::class);
    }
}

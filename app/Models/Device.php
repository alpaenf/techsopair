<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Device extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand',
        'model',
        'estimated_market_value',
        'release_year',
        'is_active',
        'is_custom',
    ];

    protected $casts = [
        'estimated_market_value' => 'integer',
        'release_year' => 'integer',
        'is_active' => 'boolean',
        'is_custom' => 'boolean',
    ];

    public function components(): HasMany
    {
        return $this->hasMany(Component::class);
    }

    public function compatibleComponents(): HasMany
    {
        return $this->hasMany(DeviceCompatibleComponent::class);
    }

    public function diagnoses(): HasMany
    {
        return $this->hasMany(Diagnosis::class);
    }
}

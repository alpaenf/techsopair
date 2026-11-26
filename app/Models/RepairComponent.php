<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RepairComponent extends Model
{
    use HasFactory;

    protected $fillable = [
        'damage_category_id',
        'name',
        'slug',
        'description',
        'difficulty_level',
        'estimated_repair_time_minutes',
    ];

    public function damageCategory(): BelongsTo
    {
        return $this->belongsTo(DamageCategory::class);
    }

    public function compatibleDevices(): HasMany
    {
        return $this->hasMany(DeviceCompatibleComponent::class);
    }

    public function serviceFees(): HasMany
    {
        return $this->hasMany(RepairServiceFee::class);
    }
}

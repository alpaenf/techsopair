<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeviceCompatibleComponent extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_id',
        'repair_component_id',
        'part_number',
        'compatibility_notes',
    ];

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function repairComponent(): BelongsTo
    {
        return $this->belongsTo(RepairComponent::class);
    }

    public function prices(): HasMany
    {
        return $this->hasMany(SparePartPrice::class);
    }
}

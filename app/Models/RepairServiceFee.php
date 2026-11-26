<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RepairServiceFee extends Model
{
    use HasFactory;

    protected $fillable = [
        'repair_component_id',
        'device_brand',
        'service_tier',
        'labor_fee_min',
        'labor_fee_max',
        'description',
    ];

    public function repairComponent(): BelongsTo
    {
        return $this->belongsTo(RepairComponent::class);
    }
}

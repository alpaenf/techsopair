<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SparePartPrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_compatible_component_id',
        'price_source_id',
        'quality_tier',
        'price_min',
        'price_max',
        'product_title',
        'reference_url',
        'last_checked_at',
        'in_stock',
    ];

    protected $casts = [
        'last_checked_at' => 'date',
        'in_stock' => 'boolean',
    ];

    public function compatibleComponent(): BelongsTo
    {
        return $this->belongsTo(DeviceCompatibleComponent::class, 'device_compatible_component_id');
    }

    public function priceSource(): BelongsTo
    {
        return $this->belongsTo(PriceSource::class);
    }
}

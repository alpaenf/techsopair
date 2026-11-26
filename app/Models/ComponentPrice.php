<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComponentPrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'component_id',
        'quality_tier',
        'price_min',
        'price_max',
        'labor_cost_min',
        'labor_cost_max',
        'price_type',
        'source',
        'updated_at_source',
    ];

    protected $casts = [
        'price_min' => 'integer',
        'price_max' => 'integer',
        'labor_cost_min' => 'integer',
        'labor_cost_max' => 'integer',
        'updated_at_source' => 'datetime',
    ];

    public function component(): BelongsTo
    {
        return $this->belongsTo(Component::class);
    }
}

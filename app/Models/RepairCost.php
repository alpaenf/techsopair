<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RepairCost extends Model
{
    use HasFactory;

    protected $fillable = [
        'diagnosis_id',
        'component_name',
        'parts_cost_min',
        'parts_cost_max',
        'labor_cost_min',
        'labor_cost_max',
        'total_cost_min',
        'total_cost_max',
        'price_type',
        'price_source',
        'tier_breakdown',
        'recommendation_type',
        'recommendation_reason',
        'device_value_estimate',
    ];

    protected $casts = [
        'parts_cost_min' => 'integer',
        'parts_cost_max' => 'integer',
        'labor_cost_min' => 'integer',
        'labor_cost_max' => 'integer',
        'total_cost_min' => 'integer',
        'total_cost_max' => 'integer',
        'device_value_estimate' => 'integer',
        'tier_breakdown' => 'array',
    ];

    public function diagnosis(): BelongsTo
    {
        return $this->belongsTo(Diagnosis::class);
    }

    public function getRecommendationTitleAttribute(): string
    {
        return match ($this->recommendation_type) {
            'optimal' => 'Kondisi Optimal (Tidak Perlu Perbaikan)',
            'repair' => 'Recommended to Repair',
            'replace' => 'Consider Replacement',
            default => 'Further Inspection Required',
        };
    }

    public function getCostToValueRatioAttribute(): ?float
    {
        if (empty($this->device_value_estimate) || $this->device_value_estimate <= 0) {
            return null;
        }

        $avgCost = ($this->total_cost_min + $this->total_cost_max) / 2;
        return ($avgCost / $this->device_value_estimate) * 100;
    }
}

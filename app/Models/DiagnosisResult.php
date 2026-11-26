<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiagnosisResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'diagnosis_id',
        'detected_category',
        'confidence_score',
        'possible_causes',
        'action_recommendations',
        'suspected_components',
        'bounding_box',
        'model_version',
        'notes',
    ];

    protected $casts = [
        'confidence_score' => 'float',
        'possible_causes' => 'array',
        'action_recommendations' => 'array',
        'suspected_components' => 'array',
        'bounding_box' => 'array',
    ];

    public function diagnosis(): BelongsTo
    {
        return $this->belongsTo(Diagnosis::class);
    }
}

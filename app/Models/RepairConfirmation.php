<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RepairConfirmation extends Model
{
    use HasFactory;

    protected $fillable = [
        'diagnosis_id',
        'user_id',
        'is_repaired',
        'replaced_components',
        'actual_cost',
        'is_still_in_use',
        'replacement_cancelled',
        'device_disposition',
        'technician_type',
        'rating',
        'feedback_notes',
        'is_demo',
        'confirmed_at',
    ];

    protected $casts = [
        'is_repaired' => 'boolean',
        'is_still_in_use' => 'boolean',
        'replacement_cancelled' => 'boolean',
        'is_demo' => 'boolean',
        'replaced_components' => 'array',
        'actual_cost' => 'integer',
        'rating' => 'integer',
        'confirmed_at' => 'datetime',
    ];

    public function diagnosis(): BelongsTo
    {
        return $this->belongsTo(Diagnosis::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

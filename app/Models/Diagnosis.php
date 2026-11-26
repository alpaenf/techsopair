<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Diagnosis extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'device_id',
        'damage_category_id',
        'description',
        'status',
        'analysis_mode',
        'is_simulation',
    ];

    protected $casts = [
        'is_simulation' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(DamageCategory::class, 'damage_category_id');
    }

    public function symptoms(): BelongsToMany
    {
        return $this->belongsToMany(Symptom::class, 'diagnosis_symptoms');
    }

    public function images(): HasMany
    {
        return $this->hasMany(DiagnosisImage::class);
    }

    public function result(): HasOne
    {
        return $this->hasOne(DiagnosisResult::class);
    }

    public function repairCost(): HasOne
    {
        return $this->hasOne(RepairCost::class);
    }

    public function repairConfirmation(): HasOne
    {
        return $this->hasOne(RepairConfirmation::class);
    }
}

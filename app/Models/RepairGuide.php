<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RepairGuide extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'damage_category_id',
        'summary',
        'content',
        'reading_time',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'reading_time' => 'integer',
    ];

    public function damageCategory(): BelongsTo
    {
        return $this->belongsTo(DamageCategory::class);
    }
}

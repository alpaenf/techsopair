<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RepairDecisionRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'rule_key',
        'rule_name',
        'rule_value',
        'value_type',
        'description',
    ];

    /**
     * Get typed rule value
     */
    public function getTypedValueAttribute(): mixed
    {
        return match ($this->value_type) {
            'integer' => (int) $this->rule_value,
            'float' => (float) $this->rule_value,
            'boolean' => filter_var($this->rule_value, FILTER_VALIDATE_BOOLEAN),
            'json' => json_decode($this->rule_value, true),
            default => $this->rule_value,
        };
    }
}

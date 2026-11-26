<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatalogSource extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'format',
        'source_url',
        'connection_status',
        'last_synced_at',
        'sync_summary',
        'is_active',
    ];

    protected $casts = [
        'last_synced_at' => 'datetime',
        'sync_summary' => 'array',
        'is_active' => 'boolean',
    ];
}

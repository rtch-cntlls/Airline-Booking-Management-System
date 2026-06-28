<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RouteClassPrice extends Model
{
    protected $fillable = [
        'route_id',
        'class',
        'multiplier'
    ];

    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class);
    }
}
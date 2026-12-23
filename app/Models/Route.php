<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Route extends Model
{
    use HasFactory;

    protected $fillable = [
        'departure_airport_id',
        'arrival_airport_id',
        'distance_miles',
        'base_price',
        'estimated_duration_minutes',
    ];

    protected function casts(): array
    {
        return [
            'distance_miles' => 'integer',
            'base_price' => 'decimal:2',
            'estimated_duration_minutes' => 'integer',
        ];
    }

    public function departureAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'departure_airport_id');
    }

    public function arrivalAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'arrival_airport_id');
    }

    public function flights(): HasMany
    {
        return $this->hasMany(Flight::class, 'route_id');
    }

    public function classPrices(): HasMany
    {
        return $this->hasMany(RouteClassPrice::class);
    }

    public function promoCodes(): HasMany
    {
        return $this->hasMany(PromoCode::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Airport extends Model
{
    use HasFactory;

    protected $fillable = [
        'iata_code',
        'name',
        'city',
        'country',
        'timezone',
    ];

    public function outboundRoutes(): HasMany
    {
        return $this->hasMany(Route::class, 'departure_airport_id');
    }

    public function inboundRoutes(): HasMany
    {
        return $this->hasMany(Route::class, 'arrival_airport_id');
    }
}

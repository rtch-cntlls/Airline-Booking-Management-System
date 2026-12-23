<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Airplane extends Model
{
    use HasFactory;

    protected $fillable = [
        'tail_number',
        'model',
        'total_capacity',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'total_capacity' => 'integer',
        ];
    }

    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class);
    }

    public function flights(): HasMany
    {
        return $this->hasMany(Flight::class);
    }
}

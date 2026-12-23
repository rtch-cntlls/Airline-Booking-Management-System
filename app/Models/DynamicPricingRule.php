<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DynamicPricingRule extends Model
{
    protected $fillable = [
        'rule_name',
        'remaining_seats_threshold',
        'days_before_departure',
        'price_modifier_percentage',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'remaining_seats_threshold' => 'integer',
            'days_before_departure' => 'integer',
            'price_modifier_percentage' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }
}

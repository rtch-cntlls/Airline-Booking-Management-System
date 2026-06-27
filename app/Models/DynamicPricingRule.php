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
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    protected $fillable = [
        'booking_reference',
        'user_id',
        'total_price',
        'status',
        'promo_code_id',
    ];

    protected function casts(): array
    {
        return [
            'total_price' => 'decimal:2',
        ];
    }

    public static function generateReference(string $prefix = 'SKL'): string
    {
        $bytes = strtoupper(bin2hex(random_bytes(4)));

        return $prefix.'-'.$bytes;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function promoCode(): BelongsTo
    {
        return $this->belongsTo(PromoCode::class, 'promo_code_id');
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function overrides(): HasMany
    {
        return $this->hasMany(BookingOverride::class);
    }
}

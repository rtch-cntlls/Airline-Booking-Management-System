<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Seat extends Model
{
    use HasFactory;

    protected $fillable = [
        'airplane_id',
        'seat_number',
        'row_number',
        'column_letter',
        'class',
        'is_active',
    ];

    public function airplane(): BelongsTo
    {
        return $this->belongsTo(Airplane::class);
    }
}
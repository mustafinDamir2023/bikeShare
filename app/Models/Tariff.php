<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tariff extends Model
{
    protected $fillable = [
        'bike_kind',
        'unlock_fee',
        'per_minute',
        'free_minutes',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'unlock_fee' => 'decimal:2',
            'per_minute' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    // Связь: тариф используется во многих поездках
    public function rides()
    {
        return $this->hasMany(Ride::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ride extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'code',
        'user_id',
        'bike_id',
        'tariff_id',
        'start_station_id',
        'end_station_id',
        'status',
        'started_at',
        'finished_at',
        'minutes',
        'amount',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
            'amount' => 'decimal:2',
        ];
    }

    // Связь: поездка принадлежит пользователю
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Связь: поездка использует один велосипед
    public function bike()
    {
        return $this->belongsTo(Bike::class);
    }

    // Связь: поездка использует один тариф
    public function tariff()
    {
        return $this->belongsTo(Tariff::class);
    }

    // Связь: поездка началась на станции
    public function startStation()
    {
        return $this->belongsTo(Station::class, 'start_station_id');
    }

    // Связь: поездка закончилась на станции (может быть null)
    public function endStation()
    {
        return $this->belongsTo(Station::class, 'end_station_id')->withDefault([
            'name' => 'Неизвестно',
        ]);
    }
}

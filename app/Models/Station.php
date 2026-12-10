<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model; // 1. Импортируем класс Attribute

class Station extends Model
{
    protected $fillable = [
        'code', 'name', 'lat', 'lng', 'capacity', 'status',
    ];

    protected function casts(): array
    {
        return [
            'lat' => 'decimal:6',
            'lng' => 'decimal:6',
        ];
    }

    // 2. Акцессор для подсчета ВСЕХ велосипедов на станции
    protected function totalBikesCount(): Attribute
    {
        return Attribute::make(
            // $this->bikes вернет уже загруженную Коллекцию (благодаря with('bikes'))
            // Метод count() посчитает элементы в памяти PHP, не обращаясь к БД
            get: fn () => $this->bikes->count()
        );
    }

    // 3. Акцессор для подсчета только ДОСТУПНЫХ велосипедов
    protected function availableBikesCount(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->bikes->where('status', 'available')->count()
        );
    }

    // --- Связи остаются без изменений ---

    public function bikes()
    {
        return $this->hasMany(Bike::class);
    }

    public function ridesAsStart()
    {
        return $this->hasMany(Ride::class, 'start_station_id');
    }

    public function ridesAsEnd()
    {
        return $this->hasMany(Ride::class, 'end_station_id');
    }
}

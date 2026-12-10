<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bike extends Model
{
    const UPDATED_AT = null;

    protected $fillable = [
        'serial',
        'kind',
        'station_id',
        'ride_id',
        'status',
        'battery_pct',
        'mileage_km',
    ];

    protected function casts(): array
    {
        return [
            'mileage_km' => 'decimal:1',
        ];
    }

    // Связь: велосипед стоит на станции (может быть null)
    public function station()
    {
        return $this->belongsTo(Station::class)->withDefault([
            'name' => 'Не на станции',
        ]);
    }

    // Связь: велосипед участвует в одной текущей поездке (может быть null)
    public function currentRide()
    {
        return $this->belongsTo(Ride::class, 'ride_id');
    }

    // Связь: велосипед имеет много заявок на обслуживание
    public function maintenanceRequests()
    {
        return $this->hasMany(MaintenanceRequest::class);
    }
}

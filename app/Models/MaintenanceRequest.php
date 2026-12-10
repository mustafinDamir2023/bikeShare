<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceRequest extends Model
{
    const UPDATED_AT = null;

    protected $fillable = [
        'bike_id',
        'reporter_id',
        'kind',
        'priority',
        'status',
        'description',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'resolved_at' => 'datetime',
        ];
    }

    // Связь: заявка относится к велосипеду
    public function bike()
    {
        return $this->belongsTo(Bike::class);
    }

    // Связь: заявка создана пользователем (может быть null)
    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id')->withDefault([
            'first_name' => 'Система',
        ]);
    }

    // Связь: заявка имеет много логов обслуживания
    public function logs()
    {
        return $this->hasMany(MaintenanceLog::class, 'request_id');
    }
}

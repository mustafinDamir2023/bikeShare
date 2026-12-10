<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'request_id',
        'mechanic_id',
        'action',
        'cost',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'cost' => 'decimal:2',
        ];
    }

    // Связь: лог относится к заявке
    public function request()
    {
        return $this->belongsTo(MaintenanceRequest::class, 'request_id');
    }

    // Связь: лог создан механиком (пользователем)
    public function mechanic()
    {
        return $this->belongsTo(User::class, 'mechanic_id');
    }
}

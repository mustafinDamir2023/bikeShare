<?php

namespace App\Events;

use App\Models\MaintenanceRequest;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BikeRepairedForClient
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $requestModel; // Заявка, чтобы взять оттуда клиента и велосипед

    public function __construct(MaintenanceRequest $requestModel)
    {
        $this->requestModel = $requestModel;
    }
}

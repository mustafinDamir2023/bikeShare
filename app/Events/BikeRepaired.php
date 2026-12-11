<?php

namespace App\Events;

use App\Models\Bike;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BikeRepaired
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $bike;

    public $newStatus;

    public function __construct(Bike $bike, string $newStatus)
    {
        $this->bike = $bike;
        $this->newStatus = $newStatus;
    }
}

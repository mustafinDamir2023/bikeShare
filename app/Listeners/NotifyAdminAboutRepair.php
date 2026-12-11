<?php

namespace App\Listeners;

use App\Events\BikeRepaired;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class NotifyAdminAboutRepair implements ShouldQueue
{
    use InteractsWithQueue;

    // Указываем, что этот слушатель должен использовать RabbitMQ
    public $connection = 'rabbitmq';

    public function handle(BikeRepaired $event): void
    {
        $bike = $event->bike;
        $statusText = $event->newStatus === 'available' ? 'ВЕРНУТЬ В СТРОЙ' : 'СПИСАТЬ (нужен новый)';

        $message = "Велосипед {$bike->serial} отремонтирован. Решение механика: {$statusText}.";

        // Отправляем письмо админу (он получит его в Mailpit)
        Mail::raw($message, function ($msg) {
            $msg->to('admin@example.com') // В реальности тут email админа
                ->subject('Отчет по ремонту BikeShare');
        });
    }
}

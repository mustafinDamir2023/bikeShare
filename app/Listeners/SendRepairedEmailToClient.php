<?php

namespace App\Listeners;

use App\Events\BikeRepairedForClient;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendRepairedEmailToClient implements ShouldQueue
{
    use InteractsWithQueue;

    // Отправляем через RabbitMQ
    public $connection = 'rabbitmq';

    public function handle(BikeRepairedForClient $event): void
    {
        $requestModel = $event->requestModel;
        $bike = $requestModel->bike;
        $client = $requestModel->reporter;

        // Если у заявки нет клиента или велосипеда — пропускаем
        if (! $bike || ! $client || ! $client->email) {
            return;
        }

        $message = "Здравствуйте, {$client->first_name}! "
                 ."Спешим сообщить, что ваш велосипед {$bike->serial}, "
                 .'о поломке которого вы сообщали, успешно отремонтирован. '
                 .'Вы можете снова арендовать его на станции. Спасибо за вашу бдительность!';

        Mail::raw($message, function ($msg) use ($client) {
            $msg->to($client->email)
                ->subject('Ваш велосипед отремонтирован! - BikeShare');
        });
    }
}

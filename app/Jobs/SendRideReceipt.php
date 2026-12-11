<?php

namespace App\Jobs;

use App\Models\Ride;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendRideReceipt implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $ride;

    // Передаем поездку в конструктор
    public function __construct(Ride $ride)
    {
        $this->ride = $ride;
    }

    // Что делать, когда воркер возьмет задачу
    public function handle(): void
    {
        // Здесь мы могли бы отправить красивое Mailable, но для примера отправим просто текст
        Mail::raw("Ваша поездка {$this->ride->code} завершена. Стоимость: {$this->ride->amount} руб.", function ($message) {
            $message->to($this->ride->user->email)
                ->subject('Чек по поездке BikeShare');
        });
    }
}

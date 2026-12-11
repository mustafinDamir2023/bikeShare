<?php

namespace App\Jobs;

use App\Models\Ride;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendRideSms implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $ride;

    public function __construct(Ride $ride)
    {
        $this->ride = $ride;
    }

    public function handle(): void
    {
        // Если у пользователя нет телефона — пропускаем
        if (! $this->ride->user->phone) {
            return;
        }

        $text = "BikeShare: Поездка {$this->ride->code} завершена. Списано: {$this->ride->amount} руб.";

        // ТУТ БУДЕТ РЕАЛЬНЫЙ СМС-ШЛЮЗ (пока просто пишем в лог)
        Log::info("СМС отправлено на номер {$this->ride->user->phone}. Текст: {$text}");

        // Пример того, как это будет выглядеть с реальным сервисом (например, через HTTP-запрос):
        // Http::post('https://sms.ru/sms/send', [
        //     'api_id' => env('SMS_API_KEY'),
        //     'to' => $this->ride->user->phone,
        //     'msg' => $text,
        // ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Events\BikeRepaired;
use App\Events\BikeRepairedForClient;
use App\Models\MaintenanceLog;
use App\Models\MaintenanceRequest;
use Illuminate\Support\Facades\Auth;

class MechanicController extends Controller
{
    // Список всех заявок
    public function requests()
    {
        // Берем все заявки, сортируем строго по дате создания (сначала новые)
        $requests = MaintenanceRequest::with(['bike', 'reporter'])
            ->orderBy('created_at', 'desc') // 👈 Сначала новые
            ->get();

        return view('pages.maintenance.requests', compact('requests'));
    }

    // Взять заявку в работу (смена статуса)
    public function takeRequest(MaintenanceRequest $requestModel)
    {
        if ($requestModel->status !== 'open') {
            return back()->with('error', 'Заявка уже в работе или завершена.');
        }

        $requestModel->update(['status' => 'in_progress']);

        // Создаем лог, что механик взял заявку
        MaintenanceLog::create([
            'request_id' => $requestModel->id,
            'mechanic_id' => Auth::id(),
            'action' => 'Взял в работу',
        ]);

        return back()->with('success', 'Заявка взята в работу!');
    }

    // Завершить заявку
    public function completeRequest(MaintenanceRequest $requestModel)
    {
        // Меняем 'resolved' на 'done'
        $requestModel->update(['status' => 'done']);

        // 2. Меняем статус велосипеда (для примера возвращаем в строй)
        $bike = $requestModel->bike;
        $bike->update(['status' => 'available']);

        MaintenanceLog::create([
            'request_id' => $requestModel->id,
            'mechanic_id' => Auth::id(),
            'action' => 'Успешно отремонтировал',
        ]);

        BikeRepaired::dispatch($bike, 'available');
        BikeRepairedForClient::dispatch($requestModel);

        return back()->with('success', 'Заявка успешно завершена!');
    }

    public function logs()
    {
        // Берем логи только текущего механика (Auth::id())
        $logs = MaintenanceLog::where('mechanic_id', Auth::id())
            ->with(['request.bike', 'request.reporter'])
            ->orderBy('id', 'desc') // 👈 Сортируем по id, так как created_at нет в модели
            ->get();

        return view('pages.maintenance.logs', compact('logs'));
    }
}

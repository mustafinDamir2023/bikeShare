<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Получаем авторизованного пользователя напрямую из запроса
        $user = $request->user();

        // Если пользователь не авторизован ИЛИ его роль не совпадает с требуемой
        if (! $user || $user->role->slug !== $role) {
            abort(403, 'Доступ запрещён');
        }

        // Исправленная строка: передаем именно $request
        return $next($request);
    }
}

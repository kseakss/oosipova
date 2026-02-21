<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Простая заглушка - для теста пропускаем всех
        // Позже можно добавить нормальную авторизацию
        return $next($request);
    }
}
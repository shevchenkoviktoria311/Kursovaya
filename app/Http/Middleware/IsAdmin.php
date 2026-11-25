<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Если пользователь не авторизован или его роль не 'admin', выкидываем на главную
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'У вас нет доступа к этой странице.');
        }

        return $next($request);
    }
}
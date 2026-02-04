<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Предполагаем, что у пользователя есть поле is_admin или метод isAdmin()
        $user = Auth::user();
        
        if (!$user->is_admin && !method_exists($user, 'isAdmin') ? false : $user->isAdmin()) {
            abort(403, 'Доступ запрещен');
        }

        return $next($request);
    }
}
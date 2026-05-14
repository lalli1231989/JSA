<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        $user = auth()->user();

        // المدير يملك كل الصلاحيات
        if ($user->role === 'admin') {
            return $next($request);
        }

        // التحقق من الدور المطلوب
        if ($role === 'accountant' && $user->role !== 'accountant') {
            abort(403, 'غير مصرح لك بالوصول لهذه الصفحة');
        }

        if ($role === 'employee' && !in_array($user->role, ['employee', 'accountant'])) {
            abort(403, 'غير مصرح لك بالوصول لهذه الصفحة');
        }

        return $next($request);
    }
}

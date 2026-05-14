<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\LoginSession;

class TrackLoginSession
{
    public function handle(Request $request, Closure $next): Response
    {
        // تسجيل الدخول عند أول طلب بعد المصادقة
        if (auth()->check() && !session()->has('login_session_id')) {
            $session = LoginSession::create([
                'user_id' => auth()->id(),
                'ip_address' => $request->ip(),
                'device_info' => $request->userAgent(),
                'login_at' => now(),
                'is_active' => true,
            ]);
            session()->put('login_session_id', $session->id);
        }

        return $next($request);
    }
}

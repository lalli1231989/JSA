<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = ['ar', 'fr'];
        $locale = null;

        if (Auth::check()) {
            $userLocale = (string) (Auth::user()->preferred_locale ?? '');
            if (in_array($userLocale, $supported, true)) {
                $locale = $userLocale;
                $request->session()->put('locale', $locale);
            }
        }

        if ($locale === null) {
            $sessionLocale = $request->session()->get('locale');
            if (is_string($sessionLocale) && in_array($sessionLocale, $supported, true)) {
                $locale = $sessionLocale;
            }
        }

        if (!in_array($locale, $supported, true)) {
            $locale = config('app.locale', 'ar');
            if (!in_array($locale, $supported, true)) {
                $locale = 'ar';
            }
            $request->session()->put('locale', $locale);
        }

        app()->setLocale($locale);

        return $next($request);
    }
}

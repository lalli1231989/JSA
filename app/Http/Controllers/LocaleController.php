<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Throwable;

class LocaleController extends Controller
{
    public function update(Request $request, string $locale)
    {
        if (!in_array($locale, ['ar', 'fr'], true)) {
            abort(404);
        }

        $request->session()->put('locale', $locale);

        if (Auth::check()) {
            $user = Auth::user();
            if (($user->preferred_locale ?? null) !== $locale) {
                try {
                    if (Schema::hasColumn($user->getTable(), 'preferred_locale')) {
                        $user->forceFill(['preferred_locale' => $locale])->save();
                    }
                } catch (Throwable) {
                    // Keep locale switch working even if migration was not applied yet.
                }
            }
        }

        return back();
    }
}

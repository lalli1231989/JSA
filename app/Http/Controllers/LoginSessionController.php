<?php

namespace App\Http\Controllers;

use App\Models\LoginSession;
use Illuminate\Http\Request;

class LoginSessionController extends Controller
{
    public function index()
    {
        $sessions = LoginSession::with('user')
            ->when(request('search'), function($query, $search) {
                $query->whereHas('user', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            })
            ->when(request('status') === 'active', function($query) {
                $query->where('is_active', true);
            })
            ->when(request('status') === 'inactive', function($query) {
                $query->where('is_active', false);
            })
            ->latest()
            ->paginate(50);

        return view('sessions.index', compact('sessions'));
    }

    public function show(LoginSession $session)
    {
        return view('sessions.show', compact('session'));
    }
}

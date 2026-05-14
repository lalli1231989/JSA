<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $query = Client::query()
            ->withCount('policies')
            ->when(request('search'), function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('full_name', 'like', "%{$search}%")
                        ->orWhere('id_card_number', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            });

        $permission = auth()->user()->getPermission();
        if ($permission && $permission->clients_scope === 'own') {
            $query->where('created_by', auth()->id());
        }

        $totalClients = (clone $query)->count();
        $clients = $query->latest()->paginate(20)->withQueryString();

        return view('clients.index', compact('clients', 'totalClients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'phone2' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'id_card_number' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);

        $validated['created_by'] = auth()->id();

        Client::create($validated);

        return redirect()->route('clients.index')->with('success', 'تم إضافة العميل بنجاح');
    }

    public function show(Client $client)
    {
        $this->authorizeClientScope($client);

        return view('clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        $this->authorizeClientScope($client);

        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $this->authorizeClientScope($client);

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'phone2' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'id_card_number' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);

        $client->update($validated);

        return redirect()->route('clients.index')->with('success', 'تم تحديث بيانات العميل بنجاح');
    }

    public function destroy(Client $client)
    {
        $this->authorizeClientScope($client);

        $client->delete();
        return redirect()->route('clients.index')->with('success', 'تم حذف العميل بنجاح');
    }

    // ✅ البحث الفوري
    public function search(Request $request)
    {
        $q = $request->get('q', '');

        if (strlen($q) < 1) {
            return response()->json([]);
        }

        $clients = Client::where(function ($query) use ($q) {
            $query->where('full_name', 'like', "%{$q}%")
            ->orWhere('id_card_number', 'like', "%{$q}%")
            ->orWhere('phone', 'like', "%{$q}%")
            ->orWhereHas('policies', function($query) use ($q) {
                $query->where('policy_number', 'like', "%{$q}%")
                      ->orWhere('certificate_number', 'like', "%{$q}%")
                      ->orWhere('vehicle_plate', 'like', "%{$q}%");
            });
        })
            ->when(optional(auth()->user()->getPermission())->clients_scope === 'own', function ($query) {
                $query->where('created_by', auth()->id());
            })
            ->limit(10)
            ->get(['id', 'full_name', 'phone', 'phone2', 'id_card_number', 'notes']);

        return response()->json($clients);
    }

    private function authorizeClientScope(Client $client): void
    {
        $user = auth()->user();
        $permission = $user?->getPermission();

        if ($user?->role !== 'admin' && $permission?->clients_scope === 'own' && (int) $client->created_by !== (int) $user->id) {
            abort(403, 'ليس لديك صلاحية الوصول إلى هذا العميل.');
        }
    }
}

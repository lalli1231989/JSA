<?php

namespace App\Http\Controllers;

use App\Models\ClaimType;
use Illuminate\Http\Request;

class ClaimTypeController extends Controller
{
    public function index()
    {
        $types = ClaimType::latest()->paginate(20);
        return view('claim_types.index', compact('types'));
    }

    public function create()
    {
        return view('claim_types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        ClaimType::create($validated);

        return redirect()->route('claim-types.index')->with('success', 'تم إضافة نوع المطالبة بنجاح!');
    }

    public function edit(ClaimType $claimType)
    {
        return view('claim_types.edit', compact('claimType'));
    }

    public function update(Request $request, ClaimType $claimType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $claimType->update($validated);

        return redirect()->route('claim-types.index')->with('success', 'تم التحديث بنجاح!');
    }

    public function destroy(ClaimType $claimType)
    {
        $claimType->delete();
        return redirect()->route('claim-types.index')->with('success', 'تم الحذف!');
    }
}

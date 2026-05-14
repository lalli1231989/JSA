<?php

namespace App\Http\Controllers;

use App\Models\InsuranceType;
use Illuminate\Http\Request;

class InsuranceTypeController extends Controller
{
    public function index()
    {
        $types = InsuranceType::latest()->paginate(20);
        return view('insurance_types.index', compact('types'));
    }

    public function create()
    {
        return view('insurance_types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_fr' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'commission_rate' => 'required|numeric|min:0|max:100',
            'is_active' => 'nullable|boolean',
            'is_vehicle_insurance' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_vehicle_insurance'] = $request->boolean('is_vehicle_insurance');

        InsuranceType::create($validated);

        return redirect()->route('insurance-types.index')->with('success', __('تم إضافة نوع التأمين بنجاح.'));
    }

    public function edit(InsuranceType $insuranceType)
    {
        return view('insurance_types.edit', compact('insuranceType'));
    }

    public function update(Request $request, InsuranceType $insuranceType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_fr' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'commission_rate' => 'required|numeric|min:0|max:100',
            'is_active' => 'nullable|boolean',
            'is_vehicle_insurance' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_vehicle_insurance'] = $request->boolean('is_vehicle_insurance');

        $insuranceType->update($validated);

        return redirect()->route('insurance-types.index')->with('success', __('تم تحديث نوع التأمين بنجاح.'));
    }

    public function destroy(InsuranceType $insuranceType)
    {
        $insuranceType->delete();
        return redirect()->route('insurance-types.index')->with('success', __('تم حذف نوع التأمين.'));
    }
}


<?php

namespace App\Http\Controllers;

use App\Models\InsuranceCompany;
use Illuminate\Http\Request;

class InsuranceCompanyController extends Controller
{
    public function index()
    {
        $companies = InsuranceCompany::latest()->paginate(20);
        return view('insurance_companies.index', compact('companies'));
    }

    public function create()
    {
        return view('insurance_companies.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_fr' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'address' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        InsuranceCompany::create($validated);

        return redirect()->route('insurance-companies.index')->with('success', 'تم إضافة الشركة بنجاح!');
    }

    public function edit(InsuranceCompany $insuranceCompany)
    {
        return view('insurance_companies.edit', compact('insuranceCompany'));
    }

    public function update(Request $request, InsuranceCompany $insuranceCompany)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_fr' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'address' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $insuranceCompany->update($validated);

        return redirect()->route('insurance-companies.index')->with('success', 'تم التحديث!');
    }

    public function destroy(InsuranceCompany $insuranceCompany)
    {
        $insuranceCompany->delete();
        return redirect()->route('insurance-companies.index')->with('success', 'تم الحذف!');
    }
}

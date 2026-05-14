<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserPermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = User::where('role', '!=', 'admin')->latest()->get();
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:6|confirmed',
            'is_active' => 'boolean',
        ]);

        $validated['role'] = 'employee';
        $validated['name'] = $validated['full_name'];
        $validated['password'] = Hash::make($validated['password']);
        $validated['is_active'] = $request->has('is_active');

        $user = User::create($validated);

        // إنشاء صلاحيات افتراضية
        UserPermission::updateOrCreate(['user_id' => $user->id], [
            'can_view_dashboard' => true,
            'can_view_clients' => true,
            'can_view_policies' => true,
            'can_view_claims' => true,
            'can_create_claim' => true,
            'can_edit_claim' => true,
            'can_delete_claim' => false,
            'can_view_company_payments' => false,
            'can_manage_company_payments' => false,
            'can_view_reports' => true,
            'can_view_production_log' => true,
            'can_create_policy' => true,
            'can_edit_policy' => true,
            'can_delete_policy' => false,
            'can_renew_policy' => true,
            'can_export_policy' => false,
            'can_print_policy' => false,
            'can_create_client' => true,
            'can_edit_client' => true,
            'can_delete_client' => false,
            'production_log_scope' => 'today',
            'policies_scope' => 'own',
            'clients_scope' => 'own',
        ]);

        return redirect()->route('employees.index')->with('success', 'تم إضافة الموظف بنجاح!');
    }

    public function edit(User $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, User $employee)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $employee->id,
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6|confirmed',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['name'] = $validated['full_name'];

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $employee->update($validated);

        return redirect()->route('employees.index')->with('success', 'تم تحديث بيانات الموظف بنجاح!');
    }

    public function destroy(User $employee)
    {
        $employee->permissions()->delete();
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'تم حذف الموظف بنجاح!');
    }
    public function sendPasswordReset(User $employee)
    {
        if ($employee->role === 'admin') {
            abort(403);
        }

        $status = Password::sendResetLink(['email' => $employee->email]);

        if ($status === Password::RESET_LINK_SENT) {
            return redirect()->route('employees.index')
                ->with('success', 'تم إرسال رابط إعادة تعيين كلمة السر للموظف. في بيئة التطوير الحالية سيظهر الرابط في ملف storage/logs/laravel.log.');
        }

        return redirect()->route('employees.index')->with('error', __($status));
    }
}

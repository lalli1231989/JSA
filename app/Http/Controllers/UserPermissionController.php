<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserPermission;
use Illuminate\Http\Request;

class UserPermissionController extends Controller
{
    public function index()
    {
        $users = User::where('role', '!=', 'admin')->get();
        return view('user_permissions.index', compact('users'));
    }

    public function edit(User $user)
    {
        $permission = UserPermission::firstOrCreate(['user_id' => $user->id]);
        return view('user_permissions.edit', compact('user', 'permission'));
    }

    public function update(Request $request, User $user)
    {
        $permission = UserPermission::firstOrCreate(['user_id' => $user->id]);

        $data = $request->validate([
            'production_log_scope' => 'required|in:today,week,month,all',
            'policies_scope' => 'required|in:own,all',
            'clients_scope' => 'required|in:own,all',
            'hidden_columns' => 'nullable|array',
            'hidden_columns.*' => 'string',
        ]);

        $checkboxes = [
            'can_view_dashboard', 'can_view_clients', 'can_view_policies',
            'can_view_claims', 'can_create_claim', 'can_edit_claim',
            'can_delete_claim', 'can_view_company_payments',
            'can_manage_company_payments', 'can_view_reports',
            'can_view_production_log', 'can_create_policy', 'can_edit_policy',
            'can_delete_policy', 'can_renew_policy', 'can_export_policy',
            'can_print_policy', 'can_create_client', 'can_edit_client',
            'can_delete_client'
        ];

        foreach ($checkboxes as $cb) {
            $data[$cb] = $request->has($cb);
        }

        $permission->update($data);

        return redirect()->route('user-permissions.index')
            ->with('success', 'تم تحديث صلاحيات الموظف بنجاح');
    }
}

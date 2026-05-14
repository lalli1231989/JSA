<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $companyLogo = Setting::get('company_logo');

        $settings = [
            'reminder_days_before' => (int) Setting::get('reminder_days_before', 7),
            'company_name' => Setting::get('company_name', config('app.name', 'Wikatik')),
            'installment_fee_4x' => (float) Setting::get('installment_fee_4x', 51),
            'installment_fee_3x' => (float) Setting::get('installment_fee_3x', 34),
            'installment_fee_2x' => (float) Setting::get('installment_fee_2x', 17),
            'company_logo' => $companyLogo,
            'company_logo_url' => $this->publicLogoUrl($companyLogo),
        ];

        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'settings' => 'nullable|array',
            'settings.company_name' => 'sometimes|nullable|string|max:255',
            'settings.reminder_days_before' => 'sometimes|required|integer|min:1|max:90',
            'settings.installment_fee_4x' => 'sometimes|required|numeric|min:0',
            'settings.installment_fee_3x' => 'sometimes|required|numeric|min:0',
            'settings.installment_fee_2x' => 'sometimes|required|numeric|min:0',
            'company_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'remove_company_logo' => 'nullable|boolean',
        ]);

        $allowedKeys = [
            'company_name',
            'reminder_days_before',
            'installment_fee_4x',
            'installment_fee_3x',
            'installment_fee_2x',
        ];

        $settingsInput = $validated['settings'] ?? [];

        foreach ($allowedKeys as $key) {
            if (array_key_exists($key, $settingsInput)) {
                Setting::set($key, $settingsInput[$key]);
            }
        }

        if ($request->boolean('remove_company_logo')) {
            $oldLogo = Setting::get('company_logo');
            if (!empty($oldLogo) && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }

            Setting::set('company_logo', '');
        }

        if ($request->hasFile('company_logo')) {
            $oldLogo = Setting::get('company_logo');
            if (!empty($oldLogo) && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }

            $logoPath = $request->file('company_logo')->store('branding', 'public');
            Setting::set('company_logo', $logoPath);
        }

        Setting::resetCache();

        return redirect()->route('settings.index')->with('success', __('تم حفظ الإعدادات بنجاح'));
    }

    private function publicLogoUrl(?string $path): ?string
    {
        if (empty($path) || !Storage::disk('public')->exists($path)) {
            return null;
        }

        return '/storage/' . ltrim($path, '/');
    }
}

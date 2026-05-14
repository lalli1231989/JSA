<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\ActivityLog;

class LogActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // تسجيل فقط عمليات POST, PUT, DELETE
        if (auth()->check() && in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            $action = match($request->method()) {
                'POST' => 'إنشاء',
                'PUT', 'PATCH' => 'تحديث',
                'DELETE' => 'حذف',
            };

            $modelType = $this->getModelType($request->path());

            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => $action . ' ' . $modelType,
                'model_type' => $modelType,
                'model_id' => $request->route()->parameter('id') ?? 0,
                'old_values' => null,
                'new_values' => $request->except(['_token', '_method', 'password', 'password_confirmation', 'current_password']),
                'ip_address' => $request->ip(),
            ]);
        }

        return $response;
    }

    private function getModelType(string $path): string
    {
        if (str_contains($path, 'clients')) return 'Client';
        if (str_contains($path, 'policies')) return 'Policy';
        if (str_contains($path, 'payments')) return 'Payment';
        if (str_contains($path, 'claims')) return 'Claim';
        if (str_contains($path, 'companies')) return 'InsuranceCompany';
        if (str_contains($path, 'types')) return 'InsuranceType';
        if (str_contains($path, 'reminders')) return 'Reminder';
        return 'Other';
    }
}

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\InsuranceCompanyController;
use App\Http\Controllers\InsuranceTypeController;
use App\Http\Controllers\PolicyController;
use App\Http\Controllers\PolicyPaymentController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\ProductionLogController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\CompanyPaymentController;
use App\Http\Controllers\ClaimTypeController;
use App\Http\Controllers\UserPermissionController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LoginSessionController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\CertificateInventoryController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\InitialDataController;
use App\Http\Controllers\SinisterLogController;
use App\Http\Controllers\CompanyPaymentsLogController;
use App\Http\Controllers\CancellationLogController;

/* ═══════════════════════════════════════════
   الصفحة الرئيسية
   ═══════════════════════════════════════════ */
Route::get('/', function () {
    return auth()->check() ? redirect('/dashboard') : view('auth.login');
});

/* ═══════════════════════════════════════════
   المصادقة (Login/Register/Logout)
   ═══════════════════════════════════════════ */
require __DIR__.'/auth.php';

/* ═══════════════════════════════════════════
   كل الروابط المحمية (تتطلب تسجيل دخول)
   ═══════════════════════════════════════════ */
Route::middleware(['auth'])->group(function () {

    /* ─── لوحة التحكم ─── */
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('permission:can_view_dashboard')
        ->name('dashboard');

    /* ─── الملف الشخصي ─── */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/locale/{locale}', [LocaleController::class, 'update'])->name('locale.update');

    /* ─── العملاء ─── */
    Route::get('/clients/search', [ClientController::class, 'search'])
        ->middleware('permission:can_view_clients')
        ->name('clients.search');
    Route::middleware('permission:can_view_clients')->group(function () {
        Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
    });
    Route::middleware('permission:can_create_client')->group(function () {
        Route::get('/clients/create', [ClientController::class, 'create'])->name('clients.create');
        Route::post('/clients', [ClientController::class, 'store'])->name('clients.store');
    });
    Route::get('/clients/{client}', [ClientController::class, 'show'])
        ->middleware('permission:can_view_clients')
        ->name('clients.show');
    Route::middleware('permission:can_edit_client')->group(function () {
        Route::get('/clients/{client}/edit', [ClientController::class, 'edit'])->name('clients.edit');
        Route::put('/clients/{client}', [ClientController::class, 'update'])->name('clients.update');
        Route::patch('/clients/{client}', [ClientController::class, 'update']);
    });
    Route::delete('/clients/{client}', [ClientController::class, 'destroy'])
        ->middleware('permission:can_delete_client')
        ->name('clients.destroy');

    /* ─── البواليص ─── */
    Route::get('/policies', [PolicyController::class, 'index'])
        ->middleware('permission:can_view_policies')
        ->name('policies.index');
    Route::get('/policies/create', [PolicyController::class, 'create'])
        ->middleware('permission:can_create_policy')
        ->name('policies.create');
    Route::post('/policies', [PolicyController::class, 'store'])
        ->middleware('permission:can_create_policy')
        ->name('policies.store');
    Route::get('/policies/{policy}', [PolicyController::class, 'show'])
        ->middleware('permission:can_view_policies')
        ->name('policies.show');
    Route::get('/policies/{policy}/edit', [PolicyController::class, 'edit'])
        ->middleware('permission:can_edit_policy')
        ->name('policies.edit');
    Route::match(['put', 'patch'], '/policies/{policy}', [PolicyController::class, 'updateSmart'])
        ->middleware('permission:can_edit_policy')
        ->name('policies.update');
    Route::delete('/policies/{policy}', [PolicyController::class, 'destroy'])
        ->middleware('permission:can_delete_policy')
        ->name('policies.destroy');

    Route::middleware('permission:can_renew_policy')->group(function () {
        Route::get('/policies/{policy}/renew', [PolicyController::class, 'renewForm'])->name('policies.renew');
        Route::post('/policies/{policy}/renew', [PolicyController::class, 'renew'])->name('policies.renew.store');
    });
    Route::middleware('permission:can_edit_policy')->group(function () {
        Route::get('/policies/{policy}/change', [PolicyController::class, 'changeForm'])->name('policies.change');
        Route::post('/policies/{policy}/change', [PolicyController::class, 'changePolicy'])->name('policies.change.store');
        Route::get('/policies/{policy}/change-vehicle', [PolicyController::class, 'changeVehicleForm'])->name('policies.change-vehicle');
        Route::post('/policies/{policy}/change-vehicle', [PolicyController::class, 'changeVehicle'])->name('policies.change-vehicle.store');
        Route::get('/policies/{policy}/change-plate', [PolicyController::class, 'changePlateForm'])->name('policies.change-plate');
        Route::post('/policies/{policy}/change-plate', [PolicyController::class, 'changePlate'])->name('policies.change-plate.store');
        Route::get('/policies/{policy}/cancel', [PolicyController::class, 'cancelForm'])->name('policies.cancel');
        Route::post('/policies/{policy}/cancel', [PolicyController::class, 'cancel'])->name('policies.cancel.store');
        Route::get('/policies/{policy}/terminate', [PolicyController::class, 'terminateForm'])->name('policies.terminate');
        Route::post('/policies/{policy}/terminate', [PolicyController::class, 'terminate'])->name('policies.terminate.store');
        Route::get('/policies/{policy}/payment', [PolicyController::class, 'paymentForm'])->name('policies.payment');
        Route::post('/policies/{policy}/payment', [PolicyController::class, 'payment'])->name('policies.payment.store');
    });

    /* ─── أداءات الشركات ─── */
    Route::get('/company-payments', [CompanyPaymentController::class, 'index'])
        ->middleware('permission:can_view_company_payments')
        ->name('company-payments.index');
    Route::post('/company-payments', [CompanyPaymentController::class, 'store'])
        ->middleware('permission:can_manage_company_payments')
        ->name('company-payments.store');

    /* ─── الدفعات ─── */
    Route::resource('payments', PolicyPaymentController::class)
        ->only(['index', 'create', 'store', 'destroy'])
        ->middleware('permission:can_edit_policy');

    /* ─── المطالبات ─── */
    Route::get('/claims/search-policy', [ClaimController::class, 'searchPolicy'])
        ->middleware('permission:can_view_claims')
        ->name('claims.search-policy');
    Route::middleware('permission:can_view_claims')->group(function () {
        Route::get('/claims', [ClaimController::class, 'index'])->name('claims.index');
    });
    Route::middleware('permission:can_create_claim')->group(function () {
        Route::get('/claims/create', [ClaimController::class, 'create'])->name('claims.create');
        Route::post('/claims', [ClaimController::class, 'store'])->name('claims.store');
    });
    Route::get('/claims/{claim}', [ClaimController::class, 'show'])
        ->middleware('permission:can_view_claims')
        ->name('claims.show');
    Route::middleware('permission:can_edit_claim')->group(function () {
        Route::get('/claims/{claim}/edit', [ClaimController::class, 'edit'])->name('claims.edit');
        Route::match(['put', 'patch'], '/claims/{claim}', [ClaimController::class, 'update'])->name('claims.update');
    });
    Route::delete('/claims/{claim}', [ClaimController::class, 'destroy'])
        ->middleware('permission:can_delete_claim')
        ->name('claims.destroy');

    /* ─── المصاريف ─── */
    Route::resource('expenses', ExpenseController::class)->except(['show'])->middleware('role:employee');

    /* ─── سجل الإنتاج ─── */
    Route::get('/production-logs', [ProductionLogController::class, 'index'])
        ->middleware('permission:can_view_production_log')
        ->name('production-logs.index');

    /* ─── التقارير ─── */
    Route::get('/reports', [ReportController::class, 'index'])
        ->middleware('permission:can_view_reports')
        ->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'exportCsv'])
        ->middleware('permission:can_export_policy')
        ->name('reports.export');
    Route::get('/reports/print', [ReportController::class, 'printPolicies'])
        ->middleware('permission:can_print_policy')
        ->name('reports.print');
    Route::get('/reports/print/{type}', [ReportController::class, 'printDetailed'])
        ->middleware('permission:can_print_policy')
        ->name('reports.print-detailed');

    /* ─── الرسائل والتذكيرات ─── */
    Route::resource('messages', MessageController::class)
        ->only(['index', 'create', 'store'])
        ->middleware('role:employee');
    Route::resource('reminders', ReminderController::class)->middleware('role:employee');

    /* ─── إدارة المدير ─── */
    Route::middleware('role:admin')->group(function () {
        Route::resource('insurance-companies', InsuranceCompanyController::class)->except(['show']);
        Route::resource('insurance-types', InsuranceTypeController::class)->except(['show']);
        Route::resource('claim-types', ClaimTypeController::class)->except(['show']);

        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
        Route::get('/certificate-inventory', [CertificateInventoryController::class, 'index'])->name('certificate-inventory.index');
        Route::post('/certificate-inventory/batches', [CertificateInventoryController::class, 'storeBatch'])->name('certificate-inventory.batches.store');
        Route::get('/setup/initial-data', [InitialDataController::class, 'index'])->name('setup.initial-data.index');
        Route::post('/setup/initial-data/accounts', [InitialDataController::class, 'storeAccount'])->name('setup.initial-data.accounts.store');
        Route::put('/setup/initial-data/accounts/{cashBox}', [InitialDataController::class, 'updateAccount'])->name('setup.initial-data.accounts.update');
        Route::delete('/setup/initial-data/accounts/{cashBox}', [InitialDataController::class, 'destroyAccount'])->name('setup.initial-data.accounts.destroy');
        Route::post('/setup/initial-data/opening-balance', [InitialDataController::class, 'setOpeningBalance'])->name('setup.initial-data.opening-balance.store');
        Route::post('/setup/initial-data/transfers', [InitialDataController::class, 'storeTransfer'])->name('setup.initial-data.transfers.store');
        Route::post('/setup/initial-data/opening-debts', [InitialDataController::class, 'storeOpeningDebt'])->name('setup.initial-data.opening-debts.store');
        Route::post('/setup/initial-data/opening-debts/{debt}/pay', [InitialDataController::class, 'payOpeningDebt'])->name('setup.initial-data.opening-debts.pay');
        Route::get('/setup/initial-data/templates/opening-debts', [InitialDataController::class, 'downloadOpeningDebtsTemplate'])->name('setup.initial-data.templates.opening-debts');
        Route::post('/setup/initial-data/import/opening-debts', [InitialDataController::class, 'importOpeningDebts'])->name('setup.initial-data.import.opening-debts');
        Route::get('/setup/initial-data/templates/legacy-policies', [InitialDataController::class, 'downloadLegacyPoliciesTemplate'])->name('setup.initial-data.templates.legacy-policies');
        Route::post('/setup/initial-data/import/legacy-policies', [InitialDataController::class, 'importLegacyPolicies'])->name('setup.initial-data.import.legacy-policies');

        Route::get('/user-permissions', [UserPermissionController::class, 'index'])->name('user-permissions.index');
        Route::get('/user-permissions/{user}/edit', [UserPermissionController::class, 'edit'])->name('user-permissions.edit');
        Route::put('/user-permissions/{user}', [UserPermissionController::class, 'update'])->name('user-permissions.update');

        Route::post('/employees/{employee}/send-password-reset', [EmployeeController::class, 'sendPasswordReset'])
            ->name('employees.send-password-reset');
        Route::resource('employees', EmployeeController::class)->except(['show']);
        Route::resource('activity-logs', ActivityLogController::class)->only(['index']);
        Route::resource('sessions', LoginSessionController::class)->only(['index']);
    });

});

    /* ─── سجل الحوادث (Sinistres) ─── */
    Route::middleware('permission:can_view_sinisters_log')->group(function () {
        Route::get('/sinisters-log', [SinisterLogController::class, 'index'])->name('sinisters-log.index');
        Route::get('/sinisters-log/{sinister}', [SinisterLogController::class, 'show'])->name('sinisters-log.show');
        Route::get('/sinisters-log/export/excel', [SinisterLogController::class, 'exportExcel'])->name('sinisters-log.export');
        Route::get('/sinisters-log/print/report', [SinisterLogController::class, 'printReport'])->name('sinisters-log.print');
    });
    Route::middleware('permission:can_create_sinister')->group(function () {
        Route::get('/sinisters-log/create', [SinisterLogController::class, 'create'])->name('sinisters-log.create');
        Route::post('/sinisters-log', [SinisterLogController::class, 'store'])->name('sinisters-log.store');
    });
    Route::middleware('permission:can_edit_sinister')->group(function () {
        Route::get('/sinisters-log/{sinister}/edit', [SinisterLogController::class, 'edit'])->name('sinisters-log.edit');
        Route::match(['put', 'patch'], '/sinisters-log/{sinister}', [SinisterLogController::class, 'update'])->name('sinisters-log.update');
    });
    Route::delete('/sinisters-log/{sinister}', [SinisterLogController::class, 'destroy'])
        ->middleware('permission:can_delete_sinister')
        ->name('sinisters-log.destroy');

    /* ─── سجل مدفوعات الشركات ─── */
    Route::middleware('permission:can_view_company_payments_log')->group(function () {
        Route::get('/company-payments-log', [CompanyPaymentsLogController::class, 'index'])->name('company-payments-log.index');
        Route::get('/company-payments-log/{payment}', [CompanyPaymentsLogController::class, 'show'])->name('company-payments-log.show');
        Route::get('/company-payments-log/export/excel', [CompanyPaymentsLogController::class, 'exportExcel'])->name('company-payments-log.export');
        Route::get('/company-payments-log/print/report', [CompanyPaymentsLogController::class, 'printReport'])->name('company-payments-log.print');
    });
    Route::middleware('permission:can_create_company_payment')->group(function () {
        Route::get('/company-payments-log/create', [CompanyPaymentsLogController::class, 'create'])->name('company-payments-log.create');
        Route::post('/company-payments-log', [CompanyPaymentsLogController::class, 'store'])->name('company-payments-log.store');
    });
    Route::middleware('permission:can_edit_company_payment')->group(function () {
        Route::get('/company-payments-log/{payment}/edit', [CompanyPaymentsLogController::class, 'edit'])->name('company-payments-log.edit');
        Route::match(['put', 'patch'], '/company-payments-log/{payment}', [CompanyPaymentsLogController::class, 'update'])->name('company-payments-log.update');
    });
    Route::delete('/company-payments-log/{payment}', [CompanyPaymentsLogController::class, 'destroy'])
        ->middleware('permission:can_delete_company_payment')
        ->name('company-payments-log.destroy');

    /* ─── سجل الإلغاءات والفسخ ─── */
    Route::middleware('permission:can_view_cancellations_log')->group(function () {
        Route::get('/cancellations-log', [CancellationLogController::class, 'index'])->name('cancellations-log.index');
        Route::get('/cancellations-log/{cancellation}', [CancellationLogController::class, 'show'])->name('cancellations-log.show');
        Route::get('/cancellations-log/export/excel', [CancellationLogController::class, 'exportExcel'])->name('cancellations-log.export');
        Route::get('/cancellations-log/print/report', [CancellationLogController::class, 'printReport'])->name('cancellations-log.print');
    });

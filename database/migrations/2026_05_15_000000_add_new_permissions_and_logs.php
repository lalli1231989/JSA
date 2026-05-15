<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('user_permissions', function (Blueprint $table) {
            // Sinisters log permissions
            $table->boolean('can_view_sinisters_log')->default(false)->after('can_delete_claim');
            $table->boolean('can_create_sinister')->default(false)->after('can_view_sinisters_log');
            $table->boolean('can_edit_sinister')->default(false)->after('can_create_sinister');
            $table->boolean('can_delete_sinister')->default(false)->after('can_edit_sinister');

            // Company payments log permissions
            $table->boolean('can_view_company_payments_log')->default(false)->after('can_delete_sinister');
            $table->boolean('can_create_company_payment')->default(false)->after('can_view_company_payments_log');
            $table->boolean('can_edit_company_payment')->default(false)->after('can_create_company_payment');
            $table->boolean('can_delete_company_payment')->default(false)->after('can_edit_company_payment');

            // Cancellations log permissions
            $table->boolean('can_view_cancellations_log')->default(false)->after('can_delete_company_payment');
            $table->boolean('can_create_cancellation')->default(false)->after('can_view_cancellations_log');
            $table->boolean('can_edit_cancellation')->default(false)->after('can_create_cancellation');
            $table->boolean('can_delete_cancellation')->default(false)->after('can_edit_cancellation');

            // Employees management
            $table->boolean('can_manage_employees')->default(false)->after('can_delete_cancellation');

            // Activity log & login sessions
            $table->boolean('can_view_activity_log')->default(false)->after('can_manage_employees');
            $table->boolean('can_view_login_sessions')->default(false)->after('can_view_activity_log');

            // Settings management
            $table->boolean('can_manage_settings')->default(false)->after('can_view_login_sessions');

            // Insurance companies & types management
            $table->boolean('can_manage_insurance_companies')->default(false)->after('can_manage_settings');
            $table->boolean('can_manage_insurance_types')->default(false)->after('can_manage_insurance_companies');

            // Claim types management
            $table->boolean('can_manage_claim_types')->default(false)->after('can_manage_insurance_types');

            // Certificate inventory
            $table->boolean('can_view_certificate_inventory')->default(false)->after('can_manage_claim_types');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_permissions', function (Blueprint $table) {
            $table->dropColumn([
                'can_view_sinisters_log',
                'can_create_sinister',
                'can_edit_sinister',
                'can_delete_sinister',
                'can_view_company_payments_log',
                'can_create_company_payment',
                'can_edit_company_payment',
                'can_delete_company_payment',
                'can_view_cancellations_log',
                'can_create_cancellation',
                'can_edit_cancellation',
                'can_delete_cancellation',
                'can_manage_employees',
                'can_view_activity_log',
                'can_view_login_sessions',
                'can_manage_settings',
                'can_manage_insurance_companies',
                'can_manage_insurance_types',
                'can_manage_claim_types',
                'can_view_certificate_inventory',
            ]);
        });
    }
};

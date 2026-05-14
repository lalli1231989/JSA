<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // الأقسام: هل يراها؟
            $table->boolean('can_view_dashboard')->default(true);
            $table->boolean('can_view_clients')->default(true);
            $table->boolean('can_view_policies')->default(true);
            $table->boolean('can_view_claims')->default(true);
            $table->boolean('can_view_company_payments')->default(false);
            $table->boolean('can_view_reports')->default(true);
            $table->boolean('can_view_production_log')->default(true);

            // العمليات داخل البواليص
            $table->boolean('can_create_policy')->default(true);
            $table->boolean('can_edit_policy')->default(true);
            $table->boolean('can_delete_policy')->default(true);
            $table->boolean('can_renew_policy')->default(true);
            $table->boolean('can_export_policy')->default(true);
            $table->boolean('can_print_policy')->default(false);

            // العمليات داخل العملاء
            $table->boolean('can_create_client')->default(true);
            $table->boolean('can_edit_client')->default(true);
            $table->boolean('can_delete_client')->default(true);

            // نطاق البيانات
            $table->enum('production_log_scope', ['today', 'week', 'month', 'all'])->default('today');
            $table->enum('policies_scope', ['own', 'all'])->default('all');
            $table->enum('clients_scope', ['own', 'all'])->default('all');

            // الأعمدة المخفية (JSON)
            $table->json('hidden_columns')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_permissions');
    }
};

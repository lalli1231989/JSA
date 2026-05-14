<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('policy_payments')) {
            return;
        }

        Schema::table('policy_payments', function (Blueprint $table) {
            if (!Schema::hasColumn('policy_payments', 'bank_reference')) {
                $table->string('bank_reference', 120)->nullable()->after('payment_method');
            }
            if (!Schema::hasColumn('policy_payments', 'check_number')) {
                $table->string('check_number', 120)->nullable()->after('bank_reference');
            }
            if (!Schema::hasColumn('policy_payments', 'check_bank_name')) {
                $table->string('check_bank_name', 120)->nullable()->after('check_number');
            }
            if (!Schema::hasColumn('policy_payments', 'check_due_date')) {
                $table->date('check_due_date')->nullable()->after('check_bank_name');
            }
            if (!Schema::hasColumn('policy_payments', 'check_status')) {
                $table->enum('check_status', ['received', 'deposited', 'encashed', 'rejected'])->nullable()->after('check_due_date');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('policy_payments')) {
            return;
        }

        Schema::table('policy_payments', function (Blueprint $table) {
            foreach (['check_status', 'check_due_date', 'check_bank_name', 'check_number', 'bank_reference'] as $column) {
                if (Schema::hasColumn('policy_payments', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};


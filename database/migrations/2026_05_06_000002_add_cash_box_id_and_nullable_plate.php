<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // إضافة cash_box_id للدفعات
        if (Schema::hasTable('policy_payments') && !Schema::hasColumn('policy_payments', 'cash_box_id')) {
            Schema::table('policy_payments', function (Blueprint $table) {
                $table->foreignId('cash_box_id')->nullable()->constrained('cash_boxes')->nullOnDelete();
            });
        }

        // إضافة cash_box_id للمصاريف
        if (Schema::hasTable('expenses') && !Schema::hasColumn('expenses', 'cash_box_id')) {
            Schema::table('expenses', function (Blueprint $table) {
                $table->foreignId('cash_box_id')->nullable()->constrained('cash_boxes')->nullOnDelete();
            });
        }

        // إضافة cash_box_id لأداءات الشركات
        if (Schema::hasTable('company_payments') && !Schema::hasColumn('company_payments', 'cash_box_id')) {
            Schema::table('company_payments', function (Blueprint $table) {
                $table->foreignId('cash_box_id')->nullable()->constrained('cash_boxes')->nullOnDelete();
            });
        }

        // جعل رقم اللوحة اختيارياً في البواليص
        if (Schema::hasTable('policies') && Schema::hasColumn('policies', 'vehicle_plate')) {
            Schema::table('policies', function (Blueprint $table) {
                $table->string('vehicle_plate', 50)->nullable()->change();
            });
        }

        // جعل رقم اللوحة اختيارياً في السجلات
        if (Schema::hasTable('policy_logs') && Schema::hasColumn('policy_logs', 'vehicle_plate')) {
            Schema::table('policy_logs', function (Blueprint $table) {
                $table->string('vehicle_plate', 50)->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        // لا نحذف للحفاظ على البيانات
    }
};

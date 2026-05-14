<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. تحديث جدول المستخدمين (المُنشأ من Breeze)
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 20)->nullable()->after('email');
            $table->enum('role', ['admin', 'employee', 'accountant'])->default('employee')->after('phone');
            $table->boolean('is_active')->default(true)->after('role');
            $table->timestamp('deleted_at')->nullable()->after('is_active');
        });

        // 2. جدول العملاء
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 255);
            $table->string('phone', 20);
            $table->string('phone2', 20)->nullable();
            $table->string('id_card_number', 50)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });

        // 3. جدول شركات التأمين
        Schema::create('insurance_companies', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('phone', 20)->nullable();
            $table->timestamps();
        });

        // 4. جدول أنواع التأمين
        Schema::create('insurance_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->timestamps();
        });

        // 5. جدول البواليص (الأهم)
        Schema::create('policies', function (Blueprint $table) {
            $table->id();
            $table->string('policy_number', 100);
            $table->foreignId('client_id')->constrained('clients');
            $table->foreignId('insurance_company_id')->constrained('insurance_companies');
            $table->foreignId('insurance_type_id')->constrained('insurance_types');
            $table->string('vehicle_plate', 50)->nullable();
            $table->decimal('price', 12, 2);
            $table->enum('payment_type', ['full', 'installment_4x', 'installment_3x', 'installment_2x'])->default('full');
            $table->decimal('installment_fees', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);
            $table->enum('payment_status', ['paid', 'debt', 'partial'])->default('debt');
            $table->decimal('amount_paid', 12, 2)->default(0);
            $table->decimal('amount_remaining', 12, 2);
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('status', ['active', 'expired', 'renewed', 'cancelled', 'terminated', 'vehicle_changed', 'plate_changed'])->default('active');
            $table->boolean('must_renew')->default(false);
            $table->foreignId('renewed_policy_id')->nullable()->constrained('policies');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });

        // 6. جدول الدفعات
        Schema::create('policy_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('policy_id')->constrained('policies');
            $table->decimal('amount', 12, 2);
            $table->date('payment_date');
            $table->enum('payment_method', ['cash', 'bank_transfer', 'check', 'other'])->default('cash');
            $table->string('reference_number', 100)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });

        // 7. جدول المطالبات
        Schema::create('claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('policy_id')->constrained('policies');
            $table->string('claim_number', 100);
            $table->string('vehicle_plate', 50)->nullable();
            $table->date('incident_date');
            $table->date('report_date');
            $table->text('description')->nullable();
            $table->enum('status', ['reported', 'under_review', 'approved', 'rejected', 'settled'])->default('reported');
            $table->decimal('amount_claimed', 12, 2)->nullable();
            $table->decimal('amount_settled', 12, 2)->nullable();
            $table->date('settlement_date')->nullable();
            $table->enum('settlement_payment_method', ['cash', 'bank_transfer', 'check'])->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });

        // 8. جدول التذكيرات
        Schema::create('reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('policy_id')->constrained('policies');
            $table->enum('reminder_type', ['renewal', 'payment'])->default('renewal');
            $table->date('reminder_date');
            $table->text('message')->nullable();
            $table->boolean('is_notified')->default(false);
            $table->enum('notified_by', ['phone', 'sms'])->nullable();
            $table->timestamp('notified_at')->nullable();
            $table->foreignId('notified_by_user')->nullable()->constrained('users');
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_hidden')->default(false);
            $table->timestamps();
        });

        // 9. جدول سجل الإنتاج
        Schema::create('production_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('policy_id')->constrained('policies');
            $table->string('client_name', 255);
            $table->string('client_phone', 20);
            $table->string('insurance_company', 255);
            $table->string('insurance_type', 255);
            $table->string('policy_number', 100);
            $table->string('vehicle_plate', 50)->nullable();
            $table->decimal('price', 12, 2);
            $table->decimal('installment_fees', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);
            $table->string('payment_status', 50);
            $table->decimal('amount_paid', 12, 2)->default(0);
            $table->decimal('amount_remaining', 12, 2);
            $table->date('start_date');
            $table->date('end_date');
            $table->string('status', 50);
            $table->string('created_by', 255);
            $table->date('created_at_log');
            $table->timestamps();
        });

        // 10. جدول الرسائل
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('clients');
            $table->foreignId('policy_id')->nullable()->constrained('policies');
            $table->enum('message_type', ['renewal_reminder', 'payment_reminder', 'custom'])->default('custom');
            $table->text('content');
            $table->enum('sent_via', ['whatsapp', 'sms', 'phone'])->default('phone');
            $table->timestamp('sent_at')->nullable();
            $table->foreignId('sent_by')->constrained('users');
            $table->enum('status', ['sent', 'delivered', 'failed'])->default('sent');
            $table->timestamps();
        });

        // 11. جدول سجل النشاطات
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('action', 255);
            $table->string('model_type', 100);
            $table->bigInteger('model_id');
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });

        // 12. جدول الإعدادات
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 255)->unique();
            $table->text('value');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 13. جدول جلسات تسجيل الدخول
        Schema::create('login_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('ip_address', 45);
            $table->string('device_info', 255)->nullable();
            $table->string('mac_address', 50)->nullable();
            $table->timestamp('login_at');
            $table->timestamp('logout_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('login_sessions');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('production_logs');
        Schema::dropIfExists('reminders');
        Schema::dropIfExists('claims');
        Schema::dropIfExists('policy_payments');
        Schema::dropIfExists('policies');
        Schema::dropIfExists('insurance_types');
        Schema::dropIfExists('insurance_companies');
        Schema::dropIfExists('clients');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'role', 'is_active', 'deleted_at']);
        });
    }
};

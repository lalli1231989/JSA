<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('opening_company_debts')) {
            Schema::create('opening_company_debts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('insurance_company_id')->constrained('insurance_companies')->cascadeOnDelete();
                $table->decimal('amount_due', 12, 2);
                $table->decimal('amount_paid', 12, 2)->default(0);
                $table->enum('payment_status', ['pending', 'partial', 'paid'])->default('pending');
                $table->date('as_of_date');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('opening_company_debt_payments')) {
            Schema::create('opening_company_debt_payments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('opening_company_debt_id')->constrained('opening_company_debts')->cascadeOnDelete();
                $table->decimal('amount', 12, 2);
                $table->date('payment_date');
                $table->enum('payment_method', ['cash', 'bank_transfer', 'check'])->default('bank_transfer');
                $table->string('bank_reference', 120)->nullable();
                $table->string('check_number', 120)->nullable();
                $table->string('check_bank_name', 120)->nullable();
                $table->date('check_due_date')->nullable();
                $table->enum('check_status', ['received', 'deposited', 'encashed', 'rejected'])->nullable();
                $table->foreignId('cash_box_id')->constrained('cash_boxes')->cascadeOnDelete();
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('opening_company_debt_payments');
        Schema::dropIfExists('opening_company_debts');
    }
};


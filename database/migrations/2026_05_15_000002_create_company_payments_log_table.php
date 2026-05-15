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
        Schema::create('company_payments_log', function (Blueprint $table) {
            $table->id();
            $table->foreignId('insurance_company_id')->constrained('insurance_companies')->onDelete('cascade');
            $table->date('payment_date');
            $table->unsignedTinyInteger('period_month')->nullable();
            $table->unsignedSmallInteger('period_year')->nullable();
            $table->date('period_from')->nullable();
            $table->date('period_to')->nullable();
            $table->decimal('amount', 12, 2);
            $table->enum('payment_method', ['cash', 'check', 'bank_transfer', 'other'])->default('cash');
            $table->string('check_number', 100)->nullable();
            $table->string('check_bank', 100)->nullable();
            $table->date('check_date')->nullable();
            $table->string('reference', 255)->nullable();
            $table->text('description')->nullable();
            $table->foreignId('cash_box_id')->nullable()->constrained('cash_boxes')->onDelete('set null');
            $table->integer('policies_count')->default(0);
            $table->decimal('total_policies_amount', 12, 2)->default(0);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_payments_log');
    }
};

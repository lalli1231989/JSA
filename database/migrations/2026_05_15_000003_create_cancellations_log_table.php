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
        Schema::create('cancellations_log', function (Blueprint $table) {
            $table->id();
            $table->foreignId('policy_id')->constrained('policies')->onDelete('cascade');
            $table->foreignId('client_id')->nullable()->constrained('clients')->onDelete('set null');
            $table->foreignId('insurance_company_id')->nullable()->constrained('insurance_companies')->onDelete('set null');
            $table->foreignId('insurance_type_id')->nullable()->constrained('insurance_types')->onDelete('set null');
            $table->enum('cancellation_type', ['cancellation', 'termination', 'annulment']);
            $table->string('policy_number', 100);
            $table->date('cancellation_date');
            $table->decimal('refund_amount', 12, 2)->default(0);
            $table->decimal('penalty_amount', 12, 2)->default(0);
            $table->decimal('net_refund', 12, 2)->default(0);
            $table->text('reason')->nullable();
            $table->foreignId('cash_box_id')->nullable()->constrained('cash_boxes')->onDelete('set null');
            $table->enum('status', ['pending', 'processed', 'refunded', 'cancelled'])->default('processed');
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
        Schema::dropIfExists('cancellations_log');
    }
};

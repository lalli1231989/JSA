<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('account_transfers')) {
            return;
        }

        Schema::create('account_transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_cash_box_id')->constrained('cash_boxes')->cascadeOnDelete();
            $table->foreignId('to_cash_box_id')->constrained('cash_boxes')->cascadeOnDelete();
            $table->decimal('amount', 12, 2);
            $table->date('transfer_date');
            $table->string('reference_number', 120)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['transfer_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_transfers');
    }
};


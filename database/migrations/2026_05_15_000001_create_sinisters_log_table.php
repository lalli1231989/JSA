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
        Schema::create('sinisters_log', function (Blueprint $table) {
            $table->id();
            $table->foreignId('policy_id')->constrained('policies')->onDelete('cascade');
            $table->foreignId('client_id')->nullable()->constrained('clients')->onDelete('set null');
            $table->foreignId('insurance_company_id')->nullable()->constrained('insurance_companies')->onDelete('set null');
            $table->foreignId('insurance_type_id')->nullable()->constrained('insurance_types')->onDelete('set null');
            $table->string('sinister_number', 100)->nullable();
            $table->enum('sinister_type', ['accident', 'theft', 'fire', 'glass_breakage', 'natural_disaster', 'collision', 'other']);
            $table->date('sinister_date');
            $table->date('declaration_date')->nullable();
            $table->text('description')->nullable();
            $table->decimal('damage_amount', 12, 2)->default(0);
            $table->decimal('indemnity_amount', 12, 2)->default(0);
            $table->enum('status', ['reported', 'in_progress', 'resolved', 'closed', 'rejected'])->default('reported');
            $table->string('file_reference', 100)->nullable();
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
        Schema::dropIfExists('sinisters_log');
    }
};

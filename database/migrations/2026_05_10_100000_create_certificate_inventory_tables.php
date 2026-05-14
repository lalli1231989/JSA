<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('certificate_batches')) {
            Schema::create('certificate_batches', function (Blueprint $table) {
                $table->id();
                $table->foreignId('insurance_type_id')->constrained('insurance_types')->cascadeOnDelete();
                $table->unsignedSmallInteger('year');
                $table->string('color_name', 60)->nullable();
                $table->string('color_hex', 20)->nullable();
                $table->string('start_number', 50);
                $table->string('end_number', 50);
                $table->unsignedInteger('total_count')->default(0);
                $table->unsignedInteger('low_stock_threshold')->default(10);
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->index(['insurance_type_id', 'year']);
            });
        }

        if (!Schema::hasTable('certificate_numbers')) {
            Schema::create('certificate_numbers', function (Blueprint $table) {
                $table->id();
                $table->foreignId('certificate_batch_id')->constrained('certificate_batches')->cascadeOnDelete();
                $table->foreignId('insurance_type_id')->constrained('insurance_types')->cascadeOnDelete();
                $table->unsignedSmallInteger('year');
                $table->string('certificate_number', 50);
                $table->enum('status', ['available', 'consumed'])->default('available');
                $table->timestamp('consumed_at')->nullable();
                $table->foreignId('consumed_by_policy_id')->nullable()->constrained('policies')->nullOnDelete();
                $table->foreignId('consumed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->unique(['year', 'certificate_number'], 'certificates_year_number_unique');
                $table->unique('consumed_by_policy_id', 'certificates_consumed_policy_unique');
                $table->index(['insurance_type_id', 'status']);
                $table->index('certificate_number');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('certificate_numbers');
        Schema::dropIfExists('certificate_batches');
    }
};


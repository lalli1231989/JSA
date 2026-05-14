<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('certificate_numbers')) {
            return;
        }

        Schema::table('certificate_numbers', function (Blueprint $table) {
            try {
                $table->dropUnique('certificates_year_number_unique');
            } catch (\Throwable) {
                // Index may already be removed in some environments.
            }
        });

        Schema::table('certificate_numbers', function (Blueprint $table) {
            try {
                $table->unique(
                    ['insurance_type_id', 'year', 'certificate_number'],
                    'certificates_type_year_number_unique'
                );
            } catch (\Throwable) {
                // Index may already exist in some environments.
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('certificate_numbers')) {
            return;
        }

        Schema::table('certificate_numbers', function (Blueprint $table) {
            try {
                $table->dropUnique('certificates_type_year_number_unique');
            } catch (\Throwable) {
                // Index may already be removed.
            }
        });

        Schema::table('certificate_numbers', function (Blueprint $table) {
            try {
                $table->unique(['year', 'certificate_number'], 'certificates_year_number_unique');
            } catch (\Throwable) {
                // Index may already exist.
            }
        });
    }
};

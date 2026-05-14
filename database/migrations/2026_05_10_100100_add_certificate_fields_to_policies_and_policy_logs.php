<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('policies')) {
            if (!Schema::hasColumn('policies', 'certificate_number')) {
                Schema::table('policies', function (Blueprint $table) {
                    $table->string('certificate_number', 100)->nullable()->after('policy_number');
                    $table->index('certificate_number');
                });
            }

            if (!Schema::hasColumn('policies', 'certificate_number_id')) {
                Schema::table('policies', function (Blueprint $table) {
                    $table->foreignId('certificate_number_id')->nullable()->after('certificate_number')
                        ->constrained('certificate_numbers')->nullOnDelete();
                });
            }
        }

        if (Schema::hasTable('policy_logs') && !Schema::hasColumn('policy_logs', 'certificate_number')) {
            Schema::table('policy_logs', function (Blueprint $table) {
                $table->string('certificate_number', 100)->nullable()->after('policy_number');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('policy_logs') && Schema::hasColumn('policy_logs', 'certificate_number')) {
            Schema::table('policy_logs', function (Blueprint $table) {
                $table->dropColumn('certificate_number');
            });
        }

        if (Schema::hasTable('policies')) {
            if (Schema::hasColumn('policies', 'certificate_number_id')) {
                Schema::table('policies', function (Blueprint $table) {
                    $table->dropConstrainedForeignId('certificate_number_id');
                });
            }

            if (Schema::hasColumn('policies', 'certificate_number')) {
                Schema::table('policies', function (Blueprint $table) {
                    $table->dropIndex(['certificate_number']);
                    $table->dropColumn('certificate_number');
                });
            }
        }
    }
};

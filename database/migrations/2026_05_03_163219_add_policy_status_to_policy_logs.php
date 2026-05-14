<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('policy_logs') && !Schema::hasColumn('policy_logs', 'policy_status')) {
            Schema::table('policy_logs', function (Blueprint $table) {
                $table->string('policy_status')->nullable()->after('payment_status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('policy_logs') && Schema::hasColumn('policy_logs', 'policy_status')) {
            Schema::table('policy_logs', function (Blueprint $table) {
                $table->dropColumn('policy_status');
            });
        }
    }
};

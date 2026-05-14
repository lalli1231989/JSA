<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('insurance_types') && !Schema::hasColumn('insurance_types', 'is_vehicle_insurance')) {
            Schema::table('insurance_types', function (Blueprint $table) {
                $table->boolean('is_vehicle_insurance')->default(true)->after('is_active');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('insurance_types') && Schema::hasColumn('insurance_types', 'is_vehicle_insurance')) {
            Schema::table('insurance_types', function (Blueprint $table) {
                $table->dropColumn('is_vehicle_insurance');
            });
        }
    }
};


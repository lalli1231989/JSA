<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('user_permissions')) {
            return;
        }

        Schema::table('user_permissions', function (Blueprint $table) {
            if (!Schema::hasColumn('user_permissions', 'can_create_claim')) {
                $table->boolean('can_create_claim')->default(true)->after('can_view_claims');
            }
            if (!Schema::hasColumn('user_permissions', 'can_edit_claim')) {
                $table->boolean('can_edit_claim')->default(true)->after('can_create_claim');
            }
            if (!Schema::hasColumn('user_permissions', 'can_delete_claim')) {
                $table->boolean('can_delete_claim')->default(false)->after('can_edit_claim');
            }
            if (!Schema::hasColumn('user_permissions', 'can_manage_company_payments')) {
                $table->boolean('can_manage_company_payments')->default(false)->after('can_view_company_payments');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('user_permissions')) {
            return;
        }

        Schema::table('user_permissions', function (Blueprint $table) {
            foreach ([
                'can_manage_company_payments',
                'can_delete_claim',
                'can_edit_claim',
                'can_create_claim',
            ] as $column) {
                if (Schema::hasColumn('user_permissions', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

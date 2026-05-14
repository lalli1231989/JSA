<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // ─────────────────────────────────────────────
        // 1. إضافة أعمدة مفقودة لجدول البواليص (policies)
        // ─────────────────────────────────────────────
        if (Schema::hasTable('policies')) {
            if (!Schema::hasColumn('policies', 'company_payment_id')) {
                Schema::table('policies', function (Blueprint $table) {
                    $table->foreignId('company_payment_id')->nullable()->after('id');
                });
            }
            if (!Schema::hasColumn('policies', 'company_payment_status')) {
                Schema::table('policies', function (Blueprint $table) {
                    $table->string('company_payment_status')->default('pending')->after('company_payment_id');
                });
            }
            if (!Schema::hasColumn('policies', 'operation_fees')) {
                Schema::table('policies', function (Blueprint $table) {
                    $table->decimal('operation_fees', 12, 2)->default(0.00)->after('installment_fees');
                });
            }
            if (!Schema::hasColumn('policies', 'amount_paid')) {
                Schema::table('policies', function (Blueprint $table) {
                    $table->decimal('amount_paid', 12, 2)->default(0.00)->after('total_amount');
                });
            }
            if (!Schema::hasColumn('policies', 'amount_remaining')) {
                Schema::table('policies', function (Blueprint $table) {
                    $table->decimal('amount_remaining', 12, 2)->default(0.00)->after('amount_paid');
                });
            }
            if (!Schema::hasColumn('policies', 'payment_status')) {
                Schema::table('policies', function (Blueprint $table) {
                    $table->string('payment_status')->default('pending')->after('amount_remaining');
                });
            }
        }

        // ─────────────────────────────────────────────
        // 2. إضافة أعمدة مفقودة لجدول العملاء (clients)
        // ─────────────────────────────────────────────
        if (Schema::hasTable('clients')) {
            if (!Schema::hasColumn('clients', 'id_card_number')) {
                Schema::table('clients', function (Blueprint $table) {
                    $table->string('id_card_number', 50)->nullable()->after('phone2');
                });
            }
            if (!Schema::hasColumn('clients', 'email')) {
                Schema::table('clients', function (Blueprint $table) {
                    $table->string('email')->nullable()->after('phone2');
                });
            }
            if (!Schema::hasColumn('clients', 'address')) {
                Schema::table('clients', function (Blueprint $table) {
                    $table->text('address')->nullable()->after('email');
                });
            }
            if (!Schema::hasColumn('clients', 'created_by')) {
                Schema::table('clients', function (Blueprint $table) {
                    $table->foreignId('created_by')->nullable()->after('notes');
                });
            }
        }

        // ─────────────────────────────────────────────
        // 2.5. إنشاء جداول مساعدة مفقودة
        // ─────────────────────────────────────────────
        if (!Schema::hasTable('claim_types')) {
            Schema::create('claim_types', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('company_payments')) {
            Schema::create('company_payments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('insurance_company_id')->constrained('insurance_companies')->cascadeOnDelete();
                $table->date('payment_date');
                $table->string('payment_method', 50);
                $table->string('bank_reference')->nullable();
                $table->decimal('total_amount', 12, 2)->default(0);
                $table->unsignedInteger('policies_count')->default(0);
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('claims') && !Schema::hasColumn('claims', 'claim_type_id')) {
            Schema::table('claims', function (Blueprint $table) {
                $table->foreignId('claim_type_id')->nullable()->after('policy_id')->constrained('claim_types')->nullOnDelete();
            });
        }

        // ─────────────────────────────────────────────
        // 3. إضافة عمولات لجدول أنواع التأمين (insurance_types)
        // ─────────────────────────────────────────────
        if (Schema::hasTable('insurance_types')) {
            if (!Schema::hasColumn('insurance_types', 'name_fr')) {
                Schema::table('insurance_types', function (Blueprint $table) {
                    $table->string('name_fr')->nullable()->after('name');
                });
            }
            if (!Schema::hasColumn('insurance_types', 'description')) {
                Schema::table('insurance_types', function (Blueprint $table) {
                    $table->text('description')->nullable()->after('name_fr');
                });
            }
            if (!Schema::hasColumn('insurance_types', 'is_active')) {
                Schema::table('insurance_types', function (Blueprint $table) {
                    $table->boolean('is_active')->default(true)->after('description');
                });
            }
            if (!Schema::hasColumn('insurance_types', 'commission_rate')) {
                Schema::table('insurance_types', function (Blueprint $table) {
                    $table->decimal('commission_rate', 5, 2)->default(0.00)->after('description');
                });
            }
        }

        if (Schema::hasTable('insurance_companies')) {
            if (!Schema::hasColumn('insurance_companies', 'name_fr')) {
                Schema::table('insurance_companies', function (Blueprint $table) {
                    $table->string('name_fr')->nullable()->after('name');
                });
            }
            if (!Schema::hasColumn('insurance_companies', 'email')) {
                Schema::table('insurance_companies', function (Blueprint $table) {
                    $table->string('email')->nullable()->after('phone');
                });
            }
            if (!Schema::hasColumn('insurance_companies', 'address')) {
                Schema::table('insurance_companies', function (Blueprint $table) {
                    $table->text('address')->nullable()->after('email');
                });
            }
            if (!Schema::hasColumn('insurance_companies', 'is_active')) {
                Schema::table('insurance_companies', function (Blueprint $table) {
                    $table->boolean('is_active')->default(true)->after('address');
                });
            }
        }

        // ─────────────────────────────────────────────
        // 4. إضافة أعمدة مفقودة لجدول المستخدمين (users)
        // ─────────────────────────────────────────────
        if (Schema::hasTable('users')) {
            if (!Schema::hasColumn('users', 'full_name')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->string('full_name')->nullable()->after('name');
                });
            }
            if (!Schema::hasColumn('users', 'phone')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->string('phone', 20)->nullable()->after('email');
                });
            }
            if (!Schema::hasColumn('users', 'role')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->string('role')->default('employee')->after('phone');
                });
            }
            if (!Schema::hasColumn('users', 'is_active')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->boolean('is_active')->default(true)->after('role');
                });
            }
        }

        // ─────────────────────────────────────────────
        // 5. إضافة أعمدة مفقودة لجدول سجل الإنتاج (policy_logs)
        // ─────────────────────────────────────────────
        if (!Schema::hasTable('policy_logs')) {
            Schema::create('policy_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('policy_id')->nullable()->constrained('policies')->nullOnDelete();
                $table->string('operation_type', 50)->default('new');
                $table->string('client_name')->nullable();
                $table->string('client_phone', 20)->nullable();
                $table->string('insurance_company')->nullable();
                $table->string('insurance_type_name')->nullable();
                $table->string('policy_number', 100)->nullable();
                $table->string('vehicle_plate', 50)->nullable();
                $table->decimal('price', 12, 2)->nullable();
                $table->decimal('installment_fees', 12, 2)->default(0);
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->decimal('total_amount', 12, 2)->nullable();
                $table->decimal('amount_paid', 12, 2)->default(0);
                $table->decimal('amount_remaining', 12, 2)->default(0);
                $table->string('payment_status', 50)->nullable();
                $table->string('payment_method', 50)->nullable();
                $table->date('company_payment_date')->nullable();
                $table->string('bank_reference')->nullable();
                $table->decimal('commission_rate', 5, 2)->nullable();
                $table->decimal('commission_amount', 12, 2)->nullable();
                $table->decimal('company_due', 12, 2)->nullable();
                $table->string('policy_status', 50)->nullable();
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('policy_logs')) {
            $columns = [
                'client_phone' => ['type' => 'string', 'length' => 20, 'nullable' => true, 'after' => 'client_name'],
                'insurance_company' => ['type' => 'string', 'length' => 255, 'nullable' => true, 'after' => 'client_phone'],
                'policy_number' => ['type' => 'string', 'length' => 100, 'nullable' => true, 'after' => 'insurance_type_name'],
                'vehicle_plate' => ['type' => 'string', 'length' => 50, 'nullable' => true, 'after' => 'policy_number'],
                'price' => ['type' => 'decimal', 'precision' => 12, 'scale' => 2, 'nullable' => true, 'after' => 'vehicle_plate'],
                'installment_fees' => ['type' => 'decimal', 'precision' => 12, 'scale' => 2, 'default' => 0.00, 'after' => 'price'],
                'amount_paid' => ['type' => 'decimal', 'precision' => 12, 'scale' => 2, 'default' => 0.00, 'after' => 'total_amount'],
                'amount_remaining' => ['type' => 'decimal', 'precision' => 12, 'scale' => 2, 'default' => 0.00, 'after' => 'amount_paid'],
                'payment_status' => ['type' => 'string', 'length' => 50, 'nullable' => true, 'after' => 'total_amount'],
                'payment_method' => ['type' => 'string', 'length' => 50, 'nullable' => true, 'after' => 'payment_status'],
                'company_payment_date' => ['type' => 'date', 'nullable' => true, 'after' => 'payment_method'],
                'bank_reference' => ['type' => 'string', 'length' => 255, 'nullable' => true, 'after' => 'company_payment_date'],
                'commission_rate' => ['type' => 'decimal', 'precision' => 5, 'scale' => 2, 'nullable' => true, 'after' => 'bank_reference'],
                'commission_amount' => ['type' => 'decimal', 'precision' => 12, 'scale' => 2, 'nullable' => true, 'after' => 'commission_rate'],
                'company_due' => ['type' => 'decimal', 'precision' => 12, 'scale' => 2, 'nullable' => true, 'after' => 'commission_amount'],
            ];

            foreach ($columns as $columnName => $config) {
                if (!Schema::hasColumn('policy_logs', $columnName)) {
                    Schema::table('policy_logs', function (Blueprint $table) use ($columnName, $config) {
                        $after = $config['after'] ?? null;

                        if ($config['type'] === 'string') {
                            $col = $table->string($columnName, $config['length'] ?? 255);
                        } elseif ($config['type'] === 'decimal') {
                            $col = $table->decimal($columnName, $config['precision'], $config['scale']);
                        } elseif ($config['type'] === 'date') {
                            $col = $table->date($columnName);
                        }

                        if ($config['nullable'] ?? false) {
                            $col->nullable();
                        }
                        if (isset($config['default'])) {
                            $col->default($config['default']);
                        }
                    });
                }
            }
        }

        // ─────────────────────────────────────────────
        // 6. إنشاء جدول صلاحيات الموظفين إذا غير موجود
        // ─────────────────────────────────────────────
        if (!Schema::hasTable('user_permissions')) {
            Schema::create('user_permissions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');

                // الأقسام
                $table->boolean('can_view_dashboard')->default(true);
                $table->boolean('can_view_clients')->default(true);
                $table->boolean('can_view_policies')->default(true);
                $table->boolean('can_view_claims')->default(true);
                $table->boolean('can_view_company_payments')->default(false);
                $table->boolean('can_view_reports')->default(true);
                $table->boolean('can_view_production_log')->default(true);

                // العمليات
                $table->boolean('can_create_policy')->default(true);
                $table->boolean('can_edit_policy')->default(true);
                $table->boolean('can_delete_policy')->default(true);
                $table->boolean('can_renew_policy')->default(true);
                $table->boolean('can_export_policy')->default(true);
                $table->boolean('can_print_policy')->default(false);
                $table->boolean('can_create_client')->default(true);
                $table->boolean('can_edit_client')->default(true);
                $table->boolean('can_delete_client')->default(true);

                // نطاق البيانات
                $table->enum('production_log_scope', ['today', 'week', 'month', 'all'])->default('today');
                $table->enum('policies_scope', ['own', 'all'])->default('all');
                $table->enum('clients_scope', ['own', 'all'])->default('all');

                // الأعمدة المخفية
                $table->json('hidden_columns')->nullable();

                $table->timestamps();
            });
        }

        // ─────────────────────────────────────────────
        // 7. إنشاء جدول المصاريف إذا غير موجود
        // ─────────────────────────────────────────────
        if (!Schema::hasTable('expenses')) {
            Schema::create('expenses', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('description')->nullable();
                $table->enum('category', ['salary', 'rent', 'utilities', 'marketing', 'maintenance', 'other']);
                $table->decimal('amount', 12, 2);
                $table->date('expense_date');
                $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
                $table->foreignId('created_by')->constrained('users');
                $table->timestamps();
            });
        }

        // ─────────────────────────────────────────────
        // 8. إنشاء جدول الإعدادات إذا غير موجود
        // ─────────────────────────────────────────────
        if (!Schema::hasTable('settings')) {
            Schema::create('settings', function (Blueprint $table) {
                $table->id();
                $table->string('agency_name')->default('وكالة التأمين');
                $table->string('agency_logo')->nullable();
                $table->integer('reminder_days')->default(7);
                $table->decimal('installment_fee_2x', 8, 2)->default(17);
                $table->decimal('installment_fee_3x', 8, 2)->default(34);
                $table->decimal('installment_fee_4x', 8, 2)->default(51);
                $table->string('default_language')->default('ar');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // لا نحذف شيئاً هنا للحفاظ على البيانات
    }
};

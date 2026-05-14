<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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

        if (Schema::hasTable('clients')) {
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
            if (!Schema::hasColumn('clients', 'id_card_number')) {
                Schema::table('clients', function (Blueprint $table) {
                    $table->string('id_card_number', 50)->nullable()->after('address');
                });
            }
            if (!Schema::hasColumn('clients', 'created_by')) {
                Schema::table('clients', function (Blueprint $table) {
                    $table->foreignId('created_by')->nullable()->after('notes');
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
                    $table->decimal('commission_rate', 5, 2)->default(0)->after('is_active');
                });
            }
        }

        if (!Schema::hasTable('claim_types')) {
            Schema::create('claim_types', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('claims') && !Schema::hasColumn('claims', 'claim_type_id')) {
            Schema::table('claims', function (Blueprint $table) {
                $table->foreignId('claim_type_id')->nullable()->after('policy_id')->constrained('claim_types')->nullOnDelete();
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

        if (Schema::hasTable('policies')) {
            if (DB::connection()->getDriverName() === 'mysql') {
                DB::statement("ALTER TABLE policies MODIFY status ENUM('active','expired','renewed','cancelled','terminated','vehicle_changed','plate_changed') DEFAULT 'active'");
            }

            if (!Schema::hasColumn('policies', 'company_payment_id')) {
                Schema::table('policies', function (Blueprint $table) {
                    $table->foreignId('company_payment_id')->nullable()->after('id');
                });
            }
            if (!Schema::hasColumn('policies', 'company_payment_status')) {
                Schema::table('policies', function (Blueprint $table) {
                    $table->string('company_payment_status', 50)->default('pending')->after('company_payment_id');
                });
            }
            if (!Schema::hasColumn('policies', 'operation_fees')) {
                Schema::table('policies', function (Blueprint $table) {
                    $table->decimal('operation_fees', 12, 2)->default(0)->after('installment_fees');
                });
            }
            if (!Schema::hasColumn('policies', 'additional_vehicle_plates')) {
                Schema::table('policies', function (Blueprint $table) {
                    $table->json('additional_vehicle_plates')->nullable()->after('vehicle_plate');
                });
            }
        }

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
                $table->string('policy_status', 50)->nullable();
                $table->string('payment_method', 50)->nullable();
                $table->date('company_payment_date')->nullable();
                $table->string('bank_reference')->nullable();
                $table->decimal('commission_rate', 5, 2)->nullable();
                $table->decimal('commission_amount', 12, 2)->nullable();
                $table->decimal('company_due', 12, 2)->nullable();
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        } else {
            $this->addPolicyLogColumns();
        }
    }

    public function down(): void
    {
        // Repair migration only. Keep existing data and schema additions in place.
    }

    private function addPolicyLogColumns(): void
    {
        $columns = [
            'operation_type' => fn (Blueprint $table) => $table->string('operation_type', 50)->default('new')->after('policy_id'),
            'client_name' => fn (Blueprint $table) => $table->string('client_name')->nullable()->after('operation_type'),
            'client_phone' => fn (Blueprint $table) => $table->string('client_phone', 20)->nullable()->after('client_name'),
            'insurance_company' => fn (Blueprint $table) => $table->string('insurance_company')->nullable()->after('client_phone'),
            'insurance_type_name' => fn (Blueprint $table) => $table->string('insurance_type_name')->nullable()->after('insurance_company'),
            'policy_number' => fn (Blueprint $table) => $table->string('policy_number', 100)->nullable()->after('insurance_type_name'),
            'vehicle_plate' => fn (Blueprint $table) => $table->string('vehicle_plate', 50)->nullable()->after('policy_number'),
            'price' => fn (Blueprint $table) => $table->decimal('price', 12, 2)->nullable()->after('vehicle_plate'),
            'installment_fees' => fn (Blueprint $table) => $table->decimal('installment_fees', 12, 2)->default(0)->after('price'),
            'start_date' => fn (Blueprint $table) => $table->date('start_date')->nullable()->after('installment_fees'),
            'end_date' => fn (Blueprint $table) => $table->date('end_date')->nullable()->after('start_date'),
            'total_amount' => fn (Blueprint $table) => $table->decimal('total_amount', 12, 2)->nullable()->after('end_date'),
            'amount_paid' => fn (Blueprint $table) => $table->decimal('amount_paid', 12, 2)->default(0)->after('total_amount'),
            'amount_remaining' => fn (Blueprint $table) => $table->decimal('amount_remaining', 12, 2)->default(0)->after('amount_paid'),
            'payment_status' => fn (Blueprint $table) => $table->string('payment_status', 50)->nullable()->after('amount_remaining'),
            'policy_status' => fn (Blueprint $table) => $table->string('policy_status', 50)->nullable()->after('payment_status'),
            'payment_method' => fn (Blueprint $table) => $table->string('payment_method', 50)->nullable()->after('policy_status'),
            'company_payment_date' => fn (Blueprint $table) => $table->date('company_payment_date')->nullable()->after('payment_method'),
            'bank_reference' => fn (Blueprint $table) => $table->string('bank_reference')->nullable()->after('company_payment_date'),
            'commission_rate' => fn (Blueprint $table) => $table->decimal('commission_rate', 5, 2)->nullable()->after('bank_reference'),
            'commission_amount' => fn (Blueprint $table) => $table->decimal('commission_amount', 12, 2)->nullable()->after('commission_rate'),
            'company_due' => fn (Blueprint $table) => $table->decimal('company_due', 12, 2)->nullable()->after('commission_amount'),
            'notes' => fn (Blueprint $table) => $table->text('notes')->nullable()->after('company_due'),
        ];

        foreach ($columns as $name => $definition) {
            if (!Schema::hasColumn('policy_logs', $name)) {
                Schema::table('policy_logs', $definition);
            }
        }
    }
};

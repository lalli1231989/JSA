<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Client;
use App\Models\InsuranceCompany;
use App\Models\InsuranceType;
use App\Models\Policy;
use App\Models\ProductionLog;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // مستخدمين
        $admin = User::create([
            'name' => 'المدير',
            'email' => 'admin@wikatik.com',
            'password' => Hash::make('password123'),
            'phone' => '0611111111',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $employee = User::create([
            'name' => 'موظف 1',
            'email' => 'employee@wikatik.com',
            'password' => Hash::make('password123'),
            'phone' => '0622222222',
            'role' => 'employee',
            'is_active' => true,
        ]);

        $accountant = User::create([
            'name' => 'المحاسب',
            'email' => 'accountant@wikatik.com',
            'password' => Hash::make('password123'),
            'phone' => '0633333333',
            'role' => 'accountant',
            'is_active' => true,
        ]);

        // شركات تأمين
        $companies = [
            ['name' => 'AXA', 'phone' => '0522123456'],
            ['name' => 'Wafa', 'phone' => '0522987654'],
            ['name' => 'RMA', 'phone' => '0522345678'],
            ['name' => 'Saham', 'phone' => '0522567890'],
        ];
        foreach ($companies as $company) {
            InsuranceCompany::create($company);
        }

        // أنواع تأمين
        $types = [
            ['name' => 'cyclo'],
            ['name' => 'auto'],
            ['name' => 'sante'],
            ['name' => 'flotte'],
            ['name' => 'marchandise'],
        ];
        foreach ($types as $type) {
            InsuranceType::create($type);
        }

        // عملاء
        $clients = [
            ['full_name' => 'أحمد العلوي', 'phone' => '0611223344', 'created_by' => $admin->id],
            ['full_name' => 'فاطمة الزهراء', 'phone' => '0622334455', 'created_by' => $employee->id],
            ['full_name' => 'محمد بنعلي', 'phone' => '0633445566', 'created_by' => $employee->id],
            ['full_name' => 'خديجة الصقلي', 'phone' => '0644556677', 'created_by' => $admin->id],
            ['full_name' => 'يوسف الرحالي', 'phone' => '0655667788', 'created_by' => $employee->id],
        ];
        foreach ($clients as $client) {
            Client::create($client);
        }

        // بواليص
        $policies = [
            [
                'policy_number' => '6724701000001',
                'client_id' => 1,
                'insurance_company_id' => 3,
                'insurance_type_id' => 1,
                'vehicle_plate' => 'J-222673',
                'price' => 2000,
                'payment_type' => 'full',
                'installment_fees' => 0,
                'total_amount' => 2000,
                'payment_status' => 'paid',
                'amount_paid' => 2000,
                'amount_remaining' => 0,
                'start_date' => '2026-01-01',
                'end_date' => '2026-12-31',
                'status' => 'active',
                'created_by' => $employee->id,
            ],
            [
                'policy_number' => '6724701000002',
                'client_id' => 2,
                'insurance_company_id' => 1,
                'insurance_type_id' => 2,
                'vehicle_plate' => 'A-12345',
                'price' => 3500,
                'payment_type' => 'installment_4x',
                'installment_fees' => 51,
                'total_amount' => 3551,
                'payment_status' => 'partial',
                'amount_paid' => 1000,
                'amount_remaining' => 2551,
                'start_date' => '2026-02-01',
                'end_date' => '2026-07-31',
                'status' => 'active',
                'created_by' => $employee->id,
            ],
            [
                'policy_number' => '6724701000003',
                'client_id' => 3,
                'insurance_company_id' => 2,
                'insurance_type_id' => 3,
                'vehicle_plate' => null,
                'price' => 5000,
                'payment_type' => 'installment_2x',
                'installment_fees' => 17,
                'total_amount' => 5017,
                'payment_status' => 'debt',
                'amount_paid' => 0,
                'amount_remaining' => 5017,
                'start_date' => '2026-03-01',
                'end_date' => '2026-08-31',
                'status' => 'active',
                'created_by' => $admin->id,
            ],
            [
                'policy_number' => '6724701000004',
                'client_id' => 4,
                'insurance_company_id' => 4,
                'insurance_type_id' => 4,
                'vehicle_plate' => 'B-98765',
                'price' => 8000,
                'payment_type' => 'full',
                'installment_fees' => 0,
                'total_amount' => 8000,
                'payment_status' => 'paid',
                'amount_paid' => 8000,
                'amount_remaining' => 0,
                'start_date' => '2025-06-01',
                'end_date' => '2026-05-15',
                'status' => 'active',
                'created_by' => $employee->id,
            ],
            [
                'policy_number' => '6724701000005',
                'client_id' => 5,
                'insurance_company_id' => 3,
                'insurance_type_id' => 1,
                'vehicle_plate' => 'C-55555',
                'price' => 1500,
                'payment_type' => 'installment_3x',
                'installment_fees' => 34,
                'total_amount' => 1534,
                'payment_status' => 'paid',
                'amount_paid' => 1534,
                'amount_remaining' => 0,
                'start_date' => '2025-01-01',
                'end_date' => '2025-12-31',
                'status' => 'expired',
                'created_by' => $employee->id,
            ],
        ];

        foreach ($policies as $policyData) {
            $policy = Policy::create($policyData);

            ProductionLog::create([
                'policy_id' => $policy->id,
                'client_name' => $policy->client->full_name,
                'client_phone' => $policy->client->phone,
                'insurance_company' => $policy->insuranceCompany->name,
                'insurance_type' => $policy->insuranceType->name,
                'policy_number' => $policy->policy_number,
                'vehicle_plate' => $policy->vehicle_plate,
                'price' => $policy->price,
                'installment_fees' => $policy->installment_fees,
                'total_amount' => $policy->total_amount,
                'payment_status' => $policy->payment_status,
                'amount_paid' => $policy->amount_paid,
                'amount_remaining' => $policy->amount_remaining,
                'start_date' => $policy->start_date,
                'end_date' => $policy->end_date,
                'status' => $policy->status,
                'created_by' => User::find($policy->created_by)->name ?? 'Admin',
                'created_at_log' => $policy->created_at->toDateString(),
            ]);
        }
    }
}

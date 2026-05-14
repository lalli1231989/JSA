<?php

namespace Tests\Feature;

use App\Models\InsuranceCompany;
use App\Models\InsuranceType;
use App\Models\Policy;
use App\Models\PolicyPayment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class InitialDataImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_legacy_policy_import_accepts_opening_customer_debt_fields(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $path = tempnam(sys_get_temp_dir(), 'legacy_policies_');
        file_put_contents($path, implode(PHP_EOL, [
            'full_name,phone,policy_number,start_date,end_date,total_amount,fees,amount_paid,amount_remaining',
            'Ahmed El Fassi,0612345678,P-OLD-001,2025-01-01,2025-12-31,3234,34,1800,1434',
        ]));

        $file = new UploadedFile($path, 'legacy_policies.csv', 'text/csv', null, true);

        try {
            $this->actingAs($user)
                ->post(route('setup.initial-data.import.legacy-policies'), [
                    'legacy_policies_file' => $file,
                ])
                ->assertRedirect(route('setup.initial-data.index'))
                ->assertSessionHas('success');
        } finally {
            @unlink($path);
        }

        $policy = Policy::query()->with(['client', 'insuranceCompany', 'insuranceType'])->firstOrFail();

        $this->assertSame('Ahmed El Fassi', $policy->client->full_name);
        $this->assertSame('0612345678', $policy->client->phone);
        $this->assertSame('P-OLD-001', $policy->policy_number);
        $this->assertSame('3234.00', (string) $policy->total_amount);
        $this->assertSame('1800.00', (string) $policy->amount_paid);
        $this->assertSame('1434.00', (string) $policy->amount_remaining);
        $this->assertSame('partial', $policy->payment_status);
        $this->assertSame('pending', $policy->company_payment_status);
        $this->assertSame('شركة غير محددة', $policy->insuranceCompany->getRawOriginal('name'));
        $this->assertSame('استيراد قديم', $policy->insuranceType->getRawOriginal('name'));
        $this->assertSame(1, PolicyPayment::query()->count());
    }

    public function test_legacy_policy_import_creates_missing_company_and_type_from_file(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $path = tempnam(sys_get_temp_dir(), 'legacy_policies_');
        file_put_contents($path, implode(PHP_EOL, [
            'client_full_name,phone,policy_number,insurance_company,insurance_type,start_date,end_date,price,fees,amount_paid,commission_rate',
            'Samira Bennani,0600000000,P-OLD-002,AtlantaSanad,Tourisme,2025-02-01,2026-01-31,"1 200,50","34,50","600,00","12,5"',
        ]));

        $file = new UploadedFile($path, 'legacy_policies.csv', 'text/csv', null, true);

        try {
            $this->actingAs($user)
                ->post(route('setup.initial-data.import.legacy-policies'), [
                    'legacy_policies_file' => $file,
                ])
                ->assertRedirect(route('setup.initial-data.index'))
                ->assertSessionHas('success');
        } finally {
            @unlink($path);
        }

        $this->assertDatabaseHas('insurance_companies', ['name' => 'AtlantaSanad']);
        $this->assertDatabaseHas('insurance_types', ['name' => 'Tourisme']);

        $policy = Policy::query()->firstOrFail();

        $this->assertSame('1235.00', (string) $policy->total_amount);
        $this->assertSame('600.00', (string) $policy->amount_paid);
        $this->assertSame('635.00', (string) $policy->amount_remaining);
        $this->assertSame(1, InsuranceCompany::query()->count());
        $this->assertSame(1, InsuranceType::query()->count());
        $this->assertEqualsWithDelta(12.5, (float) $policy->insuranceType->commission_rate, 0.001);
    }
}

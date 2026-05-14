<?php

namespace App\Services;

use App\Models\CertificateBatch;
use App\Models\CertificateNumber;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CertificateInventoryService
{
    public function createBatch(array $data): CertificateBatch
    {
        $startNumber = $this->normalize($data['start_number']);
        $endNumber = $this->normalize($data['end_number']);

        if (!ctype_digit($startNumber) || !ctype_digit($endNumber)) {
            throw new RuntimeException(__('أرقام الشهادات يجب أن تكون رقمية فقط.'));
        }

        if ((int) $startNumber > (int) $endNumber) {
            throw new RuntimeException(__('رقم البداية يجب أن يكون أصغر أو يساوي رقم النهاية.'));
        }

        $width = max(strlen($startNumber), strlen($endNumber));
        $start = (int) $startNumber;
        $end = (int) $endNumber;
        $total = ($end - $start) + 1;

        return DB::transaction(function () use ($data, $start, $end, $width, $total) {
            $batch = CertificateBatch::create([
                'insurance_type_id' => $data['insurance_type_id'],
                'year' => $data['year'],
                'color_name' => $data['color_name'] ?? null,
                'color_hex' => $data['color_hex'] ?? null,
                'start_number' => str_pad((string) $start, $width, '0', STR_PAD_LEFT),
                'end_number' => str_pad((string) $end, $width, '0', STR_PAD_LEFT),
                'total_count' => $total,
                'low_stock_threshold' => $data['low_stock_threshold'] ?? 10,
                'notes' => $data['notes'] ?? null,
                'created_by' => $data['created_by'] ?? null,
            ]);

            $chunk = [];
            $now = now();
            for ($number = $start; $number <= $end; $number++) {
                $chunk[] = [
                    'certificate_batch_id' => $batch->id,
                    'insurance_type_id' => $data['insurance_type_id'],
                    'year' => $data['year'],
                    'certificate_number' => str_pad((string) $number, $width, '0', STR_PAD_LEFT),
                    'status' => 'available',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                if (count($chunk) === 1000) {
                    CertificateNumber::insert($chunk);
                    $chunk = [];
                }
            }

            if (!empty($chunk)) {
                CertificateNumber::insert($chunk);
            }

            return $batch;
        });
    }

    public function consumeForPolicy(
        int $insuranceTypeId,
        int $year,
        string $certificateNumber,
        int $policyId,
        int $userId
    ): CertificateNumber {
        $normalized = $this->normalize($certificateNumber);

        $certificate = CertificateNumber::query()
            ->where('insurance_type_id', $insuranceTypeId)
            ->where('year', $year)
            ->where('certificate_number', $normalized)
            ->lockForUpdate()
            ->first();

        if (!$certificate) {
            throw new RuntimeException(__('رقم الشهادة غير موجود في المخزون لهذا النوع/السنة.'));
        }

        if ($certificate->status === 'consumed') {
            if ((int) $certificate->consumed_by_policy_id === $policyId) {
                return $certificate;
            }

            throw new RuntimeException(__('رقم الشهادة مستهلك بالفعل ولا يمكن استعماله مرة ثانية.'));
        }

        $certificate->update([
            'status' => 'consumed',
            'consumed_at' => now(),
            'consumed_by_policy_id' => $policyId,
            'consumed_by_user_id' => $userId,
        ]);

        return $certificate->fresh();
    }

    public function normalize(string $value): string
    {
        return trim($value);
    }
}

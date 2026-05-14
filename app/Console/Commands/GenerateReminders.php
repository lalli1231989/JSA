<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Policy;
use App\Models\Reminder;
use Carbon\Carbon;

class GenerateReminders extends Command
{
    protected $signature = 'reminders:generate';
    protected $description = 'إنشاء تذكيرات تلقائية للبواليص التي تنتهي خلال أسبوعين';

    public function handle()
    {
        $today = Carbon::today();
        $twoWeeksLater = $today->copy()->addDays(14);

        // البحث عن البواليص النشطة التي تنتهي خلال أسبوعين
        $policies = Policy::where('status', 'active')
            ->where('end_date', '>=', $today)
            ->where('end_date', '<=', $twoWeeksLater)
            ->whereDoesntHave('reminders', function ($query) {
                $query->whereDate('reminder_date', '>=', Carbon::today());
            })
            ->get();

        $count = 0;

        foreach ($policies as $policy) {
            // التحقق من عدم وجود تذكير سابق لنفس البوليصة
            $exists = Reminder::where('policy_id', $policy->id)
                ->where('reminder_type', 'renewal')
                ->whereDate('created_at', '>=', Carbon::today()->subDays(7))
                ->exists();

            if (!$exists) {
                Reminder::create([
                    'policy_id' => $policy->id,
                    'reminder_type' => 'renewal',
                    'reminder_date' => $policy->end_date->copy()->subDays(7),
                    'message' => 'تذكير: بوليصة ' . $policy->policy_number . ' للعميل ' . ($policy->client->full_name ?? '') . ' تنتهي بتاريخ ' . $policy->end_date->format('Y-m-d'),
                    'is_notified' => false,
                    'is_hidden' => false,
                ]);
                $count++;
            }
        }

        $this->info("تم إنشاء {$count} تذكير جديد.");
    }
}

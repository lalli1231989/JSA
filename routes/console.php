<?php

use Illuminate\Support\Facades\Schedule;

// تشغيل توليد التذكيرات يومياً الساعة 9 صباحاً
Schedule::command('reminders:generate')->dailyAt('09:00');

// إخفاء التذكيرات التي مر عليها 24 ساعة دون إشعار
Schedule::call(function () {
    \App\Models\Reminder::where('is_notified', false)
        ->where('is_hidden', false)
        ->where('created_at', '<=', now()->subHours(24))
        ->update(['is_hidden' => true]);
})->daily();

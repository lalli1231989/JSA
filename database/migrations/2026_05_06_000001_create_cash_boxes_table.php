<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cash_boxes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['cash', 'bank', 'check'])->default('cash');
            $table->decimal('current_balance', 12, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // إدخال صناديق افتراضية
        DB::table('cash_boxes')->insert([
            ['name' => 'الصندوق النقدي', 'type' => 'cash', 'current_balance' => 0, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'البنك المغربي', 'type' => 'bank', 'current_balance' => 0, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'شيكات تحت التحصيل', 'type' => 'check', 'current_balance' => 0, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_boxes');
    }
};

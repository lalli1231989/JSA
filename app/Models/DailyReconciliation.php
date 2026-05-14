<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyReconciliation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'date', 'opening_balance', 'total_collected',
        'total_expenses', 'total_refunds', 'expected_balance',
        'actual_balance', 'difference', 'status', 'notes'
    ];

    protected $casts = [
        'date' => 'date',
        'opening_balance' => 'decimal:2',
        'total_collected' => 'decimal:2',
        'total_expenses' => 'decimal:2',
        'total_refunds' => 'decimal:2',
        'expected_balance' => 'decimal:2',
        'actual_balance' => 'decimal:2',
        'difference' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'open' => __('مفتوحة'),
            'closed' => __('مغلقة'),
            'discrepancy' => __('فروقات'),
            default => $this->status,
        };
    }
}

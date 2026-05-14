<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'category', 'amount',
        'expense_date', 'user_id', 'created_by', 'cash_box_id'
    ];

    protected $casts = [
        'expense_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function cashBox()
    {
        return $this->belongsTo(CashBox::class);
    }

    public function getCategoryLabelAttribute()
    {
        return match($this->category) {
            'salary' => 'رواتب الموظفين',
            'rent' => 'الكراء',
            'utilities' => 'الخدمات',
            'marketing' => 'تسويق',
            'maintenance' => 'صيانة',
            'other' => 'أخرى',
            default => $this->category,
        };
    }
}

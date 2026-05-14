<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountingJournal extends Model
{
    use HasFactory;

    protected $table = 'accounting_journal';

    protected $fillable = [
        'date', 'time', 'reference_type', 'reference_id',
        'user_id', 'cash_box_id', 'description',
        'debit', 'credit', 'balance'
    ];

    protected $casts = [
        'date' => 'date',
        'debit' => 'decimal:2',
        'credit' => 'decimal:2',
        'balance' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cashBox()
    {
        return $this->belongsTo(CashBox::class);
    }
}

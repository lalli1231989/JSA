<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountTransfer extends Model
{
    use HasFactory;

    protected $fillable = [
        'from_cash_box_id',
        'to_cash_box_id',
        'amount',
        'transfer_date',
        'reference_number',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transfer_date' => 'date',
    ];

    public function fromCashBox()
    {
        return $this->belongsTo(CashBox::class, 'from_cash_box_id');
    }

    public function toCashBox()
    {
        return $this->belongsTo(CashBox::class, 'to_cash_box_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}


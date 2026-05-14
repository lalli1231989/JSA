<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'policy_id',
        'reminder_type',
        'reminder_date',
        'message',
        'is_notified',
        'notified_by',
        'notified_at',
        'notified_by_user',
        'expires_at',
        'is_hidden',
    ];

    protected $casts = [
        'reminder_date' => 'date',
        'notified_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_notified' => 'boolean',
        'is_hidden' => 'boolean',
    ];

    // العلاقات
    public function policy()
    {
        return $this->belongsTo(Policy::class);
    }

    public function notifiedByUser()
    {
        return $this->belongsTo(User::class, 'notified_by_user');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InsuranceCompany extends Model
{
    use HasFactory;

    protected $appends = ['localized_name'];

    protected $fillable = [
        'name',
        'name_fr',
        'phone',
        'email',
        'address',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // العلاقات
    public function policies()
    {
        return $this->hasMany(Policy::class);
    }

    public function getNameAttribute($value): string
    {
        if (app()->getLocale() !== 'fr') {
            return (string) $value;
        }

        $frenchName = (string) ($this->attributes['name_fr'] ?? '');
        if ($frenchName !== '') {
            return $frenchName;
        }

        return (string) __((string) $value);
    }

    public function getLocalizedNameAttribute(): string
    {
        return $this->name;
    }
}

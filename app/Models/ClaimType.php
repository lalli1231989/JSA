<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClaimType extends Model
{
    protected $appends = ['localized_name'];

    protected $fillable = ['name', 'description', 'is_active'];

    public function claims()
    {
        return $this->hasMany(Claim::class);
    }

    public function getNameAttribute($value): string
    {
        if (app()->getLocale() !== 'fr') {
            return (string) $value;
        }

        return (string) __((string) $value);
    }

    public function getLocalizedNameAttribute(): string
    {
        return $this->name;
    }
}

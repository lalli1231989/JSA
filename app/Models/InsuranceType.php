<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InsuranceType extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'name_fr', 'description', 'is_active', 'is_vehicle_insurance', 'commission_rate'];
    protected $appends = ['localized_name'];

    public function policies()
    {
        return $this->hasMany(Policy::class);
    }

    public function certificateBatches()
    {
        return $this->hasMany(CertificateBatch::class);
    }

    public function certificateNumbers()
    {
        return $this->hasMany(CertificateNumber::class);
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

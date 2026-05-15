<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'full_name',
        'email',
        'password',
        'phone',
        'role',
        'is_active',
        'preferred_locale',
        'deleted_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'deleted_at' => 'datetime',
        ];
    }

    // العلاقات
    public function clients()
    {
        return $this->hasMany(Client::class, 'created_by');
    }

    public function policies()
    {
        return $this->hasMany(Policy::class, 'created_by');
    }

    public function claims()
    {
        return $this->hasMany(Claim::class, 'created_by');
    }

    public function reminders()
    {
        return $this->hasMany(Reminder::class, 'notified_by_user');
    }

    public function loginSessions()
    {
        return $this->hasMany(LoginSession::class);
    }

    // Methods للصلاحيات
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isEmployee()
    {
        return $this->role === 'employee';
    }

    public function isAccountant()
    {
        // تم إلغاء دور المحاسب - الاقتصار على المدير والموظف
        return false;
    }

        public function permissions()
    {
        return $this->hasOne(UserPermission::class);
    }

    protected static function booted()
    {
        static::created(function ($user) {
            if ($user->role !== 'admin') {
                UserPermission::firstOrCreate(['user_id' => $user->id]);
            }
        });
    }

        public function hasPermission($field)
    {
        if ($this->role === 'admin') {
            return true;
        }

        $permission = $this->permissions;
        if (!$permission) {
            return false;
        }

        return $permission->$field;
    }

    public function getPermission()
    {
        if ($this->role === 'admin') {
            return null;
        }
        return $this->permissions;
    }

}

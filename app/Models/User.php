<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        "name",
        "email",
        "password",
        "role",
        "status",
        "last_login_at",
    ];

    protected $hidden = [
        "password",
        "remember_token",
    ];

    protected $casts = [
        "email_verified_at" => "datetime",
        "last_login_at" => "datetime",
        "status" => "boolean",
    ];

    public function customerProfile()
    {
        return $this->hasOne(CustomerProfile::class);
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function isCustomer(): bool
    {
        return in_array(strtolower((string) $this->role), ["customer", "customers"], true);
    }
}

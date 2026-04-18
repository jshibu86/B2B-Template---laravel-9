<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        "user_id",
        "business_category_id",
        "company_name",
        "primary_contact_name",
        "phone",
        "cutoff_time",
        "timezone",
        "currency_code",
        "is_active",
        "onboarded_at",
    ];

    protected $casts = [
        "is_active" => "boolean",
        "onboarded_at" => "datetime",
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function businessCategory()
    {
        return $this->belongsTo(BusinessCategory::class);
    }

    public function cart()
    {
        return $this->hasOne(Cart::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}

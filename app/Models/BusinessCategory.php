<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        "name",
        "slug",
        "description",
        "status",
    ];

    protected $casts = [
        "status" => "boolean",
    ];

    public function customers()
    {
        return $this->hasMany(CustomerProfile::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, "business_category_product");
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductPriceTier extends Model
{
    use HasFactory;

    protected $fillable = [
        "product_id",
        "customer_profile_id",
        "min_quantity",
        "max_quantity",
        "unit_price",
        "discount_percent",
    ];

    protected $casts = [
        "unit_price" => "decimal:2",
        "discount_percent" => "decimal:2",
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function customerProfile()
    {
        return $this->belongsTo(CustomerProfile::class);
    }
}

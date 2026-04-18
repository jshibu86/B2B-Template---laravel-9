<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $appends = [
        "image_url",
    ];

    protected $fillable = [
        "name",
        "slug",
        "sku",
        "description",
        "product_type",
        "unit",
        "image_path",
        "default_price",
        "stock_quantity",
        "is_available",
    ];

    protected $casts = [
        "default_price" => "decimal:2",
        "is_available" => "boolean",
    ];

    public function businessCategories()
    {
        return $this->belongsToMany(BusinessCategory::class, "business_category_product");
    }

    public function priceTiers()
    {
        return $this->hasMany(ProductPriceTier::class)->orderBy("min_quantity");
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image_path) {
            return null;
        }

        if (str_starts_with($this->image_path, "http://") || str_starts_with($this->image_path, "https://")) {
            return $this->image_path;
        }

        return asset("storage/" . ltrim($this->image_path, "/"));
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        "customer_profile_id",
        "order_number",
        "order_date",
        "cutoff_at",
        "locked_at",
        "status",
        "currency_code",
        "subtotal",
        "discount_total",
        "tax_total",
        "grand_total",
        "notes",
        "is_split",
    ];

    protected $casts = [
        "order_date" => "date",
        "cutoff_at" => "datetime",
        "locked_at" => "datetime",
        "subtotal" => "decimal:2",
        "discount_total" => "decimal:2",
        "tax_total" => "decimal:2",
        "grand_total" => "decimal:2",
        "is_split" => "boolean",
    ];

    public function customerProfile()
    {
        return $this->belongsTo(CustomerProfile::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    public function statusHistory()
    {
        return $this->hasMany(OrderStatusHistory::class)->orderBy("changed_at");
    }

    public function splitBatches()
    {
        return $this->hasMany(SplitOrderBatch::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SplitOrderBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        "order_id",
        "batch_name",
        "status",
        "assigned_quantity",
        "fulfilled_quantity",
        "notes",
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}

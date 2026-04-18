<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        "order_id",
        "invoice_number",
        "issued_at",
        "due_at",
        "status",
        "subtotal",
        "tax_total",
        "grand_total",
        "pdf_path",
        "emailed_at",
        "notes",
    ];

    protected $casts = [
        "issued_at" => "datetime",
        "due_at" => "datetime",
        "emailed_at" => "datetime",
        "subtotal" => "decimal:2",
        "tax_total" => "decimal:2",
        "grand_total" => "decimal:2",
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        "key",
        "value",
    ];

    public static function get(string $key, $default = null)
    {
        return static::where("key", $key)->value("value") ?? $default;
    }

    public static function putValue(string $key, $value): self
    {
        return static::updateOrCreate(
            ["key" => $key],
            ["value" => is_array($value) ? json_encode($value) : (string) $value]
        );
    }
}

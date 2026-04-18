<?php

namespace App\Support;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Collection;

class PortalAccess
{
    public static function groupNames(?Authenticatable $user): Collection
    {
        if (!$user) {
            return collect();
        }

        if (method_exists($user, "group")) {
            return $user->group()->pluck("group")->filter();
        }

        if (isset($user->user_group_name)) {
            return collect([$user->user_group_name])->filter();
        }

        if (isset($user->role)) {
            return collect([$user->role])->filter();
        }

        return collect();
    }

    public static function isCustomer(?Authenticatable $user): bool
    {
        return self::groupNames($user)->contains(function ($group) {
            $value = strtolower(trim((string) $group));
            return $value === "customer" || $value === "customers" || str_contains($value, "customer");
        });
    }

    public static function redirectPath(?Authenticatable $user): string
    {
        return self::isCustomer($user)
            ? route("customer-portal.dashboard")
            : route("admin-portal.dashboard");
    }
}

<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CustomerPortalActionController extends Controller
{
    public function __construct(private CustomerPortalController $portalController)
    {
    }

    public function stats(Request $request): JsonResponse
    {
        $data = $this->portalController->portalData($request);

        return response()->json([
            "message" => "Dashboard stats refreshed successfully.",
            "stats" => [
                "pendingOrders" => $data["stats"][0]["value"],
                "recentOrders" => $data["stats"][1]["value"],
                "openTickets" => $data["stats"][2]["value"],
                "invoiceAlerts" => $data["stats"][3]["value"],
            ],
        ]);
    }

    public function preferences(Request $request): JsonResponse
    {
        $request->validate([
            "email_updates" => ["required", "boolean"],
            "invoice_reminders" => ["required", "boolean"],
        ]);

        ActivityLog::create([
            "user_id" => $request->user()->id,
            "event_type" => "preferences_updated",
            "description" => "Notification preferences updated.",
            "ip_address" => $request->ip(),
            "user_agent" => (string) $request->userAgent(),
            "meta" => $request->only("email_updates", "invoice_reminders"),
        ]);

        return response()->json([
            "message" => "Notification preferences updated successfully.",
        ]);
    }

    public function tickets(Request $request)
    {
        $request->validate([
            "subject" => ["required", "string", "min:6", "max:120"],
            "message" => ["required", "string", "min:15", "max:600"],
        ]);

        ActivityLog::create([
            "user_id" => $request->user()->id,
            "event_type" => "support_ticket",
            "description" => $request->subject,
            "ip_address" => $request->ip(),
            "user_agent" => (string) $request->userAgent(),
            "meta" => ["message" => $request->message],
        ]);

        return $request->expectsJson()
            ? response()->json(["message" => "Support request submitted successfully."])
            : back()->with("status", "Support request submitted successfully.");
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            "sku" => ["required", "string"],
            "quantity" => ["required", "integer", "min:1"],
        ]);

        $profile = $request->user()->customerProfile;
        $product = Product::where("sku", $request->sku)->firstOrFail();
        $cart = Cart::firstOrCreate(["customer_profile_id" => $profile->id], ["status" => "active"]);
        $price = $this->resolveTierPrice($product, $profile->id, (int) $request->quantity);

        $item = CartItem::updateOrCreate(
            ["cart_id" => $cart->id, "product_id" => $product->id],
            [
                "quantity" => (int) $request->quantity,
                "unit_price" => $price,
                "line_total" => $price * (int) $request->quantity,
            ]
        );

        if ($request->expectsJson()) {
            return response()->json([
                "message" => $product->name . " added to cart.",
                "item" => $item,
            ]);
        }

        return back()->with("status", $product->name . " added to cart.");
    }

    public function updateCart(Request $request)
    {
        $request->validate([
            "item_id" => ["required", "integer"],
            "quantity" => ["required", "integer", "min:1"],
        ]);

        $profile = $request->user()->customerProfile;
        $item = CartItem::whereHas("cart", fn($query) => $query->where("customer_profile_id", $profile->id))
            ->with("product")
            ->findOrFail($request->item_id);

        $price = $this->resolveTierPrice($item->product, $profile->id, (int) $request->quantity);
        $item->update([
            "quantity" => (int) $request->quantity,
            "unit_price" => $price,
            "line_total" => $price * (int) $request->quantity,
        ]);

        return $request->expectsJson()
            ? response()->json(["message" => "Cart updated successfully."])
            : back()->with("status", "Cart updated successfully.");
    }

    public function removeCartItem(Request $request)
    {
        $request->validate([
            "item_id" => ["required", "integer"],
        ]);

        $profile = $request->user()->customerProfile;
        $item = CartItem::whereHas("cart", fn($query) => $query->where("customer_profile_id", $profile->id))
            ->findOrFail($request->item_id);
        $item->delete();

        return $request->expectsJson()
            ? response()->json(["message" => "Cart item removed."])
            : back()->with("status", "Cart item removed.");
    }

    public function clearCart(Request $request)
    {
        $profile = $request->user()->customerProfile;
        $cart = Cart::where("customer_profile_id", $profile->id)->first();
        if ($cart) {
            $cart->items()->delete();
        }

        return $request->expectsJson()
            ? response()->json(["message" => "Cart cleared."])
            : back()->with("status", "Cart cleared.");
    }

    public function checkout(Request $request)
    {
        $profile = $request->user()->customerProfile;
        $data = $this->portalController->portalData($request);

        if ($data["orderLocked"]) {
            return $request->expectsJson()
                ? response()->json(["message" => "Orders are locked after the daily cut-off time."], 422)
                : back()->withErrors(["cutoff" => "Orders are locked after the daily cut-off time."]);
        }

        $cart = Cart::with("items.product")->where("customer_profile_id", $profile->id)->firstOrFail();
        if ($cart->items->isEmpty()) {
            return $request->expectsJson()
                ? response()->json(["message" => "Add products to the cart before checkout."], 422)
                : back()->withErrors(["cart" => "Add products to the cart before checkout."]);
        }

        $order = DB::transaction(function () use ($profile, $cart) {
            $subtotal = (float) $cart->items->sum("line_total");
            $taxTotal = round($subtotal * 0.05, 2);
            $grandTotal = $subtotal + $taxTotal;

            $order = Order::create([
                "customer_profile_id" => $profile->id,
                "order_number" => "PO-" . now()->format("YmdHis"),
                "order_date" => now()->toDateString(),
                "cutoff_at" => now()->setTimeFromTimeString($profile->cutoff_time),
                "status" => "pending",
                "currency_code" => $profile->currency_code,
                "subtotal" => $subtotal,
                "tax_total" => $taxTotal,
                "grand_total" => $grandTotal,
            ]);

            foreach ($cart->items as $cartItem) {
                OrderItem::create([
                    "order_id" => $order->id,
                    "product_id" => $cartItem->product_id,
                    "product_name" => $cartItem->product->name,
                    "sku" => $cartItem->product->sku,
                    "quantity" => $cartItem->quantity,
                    "unit_price" => $cartItem->unit_price,
                    "line_total" => $cartItem->line_total,
                ]);
            }

            Invoice::create([
                "order_id" => $order->id,
                "invoice_number" => "INV-" . now()->format("YmdHis"),
                "issued_at" => now(),
                "due_at" => now()->addDays(14),
                "status" => "issued",
                "subtotal" => $subtotal,
                "tax_total" => $taxTotal,
                "grand_total" => $grandTotal,
            ]);

            $cart->items()->delete();

            return $order;
        });

        if ($request->expectsJson()) {
            return response()->json([
                "message" => "Daily order created successfully.",
                "order_number" => $order->order_number,
            ]);
        }

        return redirect()
            ->route("customer-portal.orders")
            ->with("status", "Daily order {$order->order_number} created successfully.");
    }

    public function reorder(Request $request, string $orderNumber)
    {
        $profile = $request->user()->customerProfile;
        $order = Order::with("items.product")->where("customer_profile_id", $profile->id)
            ->where("order_number", $orderNumber)
            ->firstOrFail();

        $cart = Cart::firstOrCreate(["customer_profile_id" => $profile->id], ["status" => "active"]);
        $cart->items()->delete();

        foreach ($order->items as $orderItem) {
            $price = $this->resolveTierPrice($orderItem->product, $profile->id, $orderItem->quantity);
            CartItem::create([
                "cart_id" => $cart->id,
                "product_id" => $orderItem->product_id,
                "quantity" => $orderItem->quantity,
                "unit_price" => $price,
                "line_total" => $price * $orderItem->quantity,
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                "message" => "Previous order loaded into cart with current pricing.",
                "redirect" => route("customer-portal.cart"),
            ]);
        }

        return redirect()
            ->route("customer-portal.cart")
            ->with("status", "Previous order loaded into cart with current pricing.");
    }

    private function resolveTierPrice(Product $product, int $customerProfileId, int $quantity): float
    {
        $tier = $product->priceTiers()
            ->where(function ($query) use ($customerProfileId) {
                $query->whereNull("customer_profile_id")
                    ->orWhere("customer_profile_id", $customerProfileId);
            })
            ->where("min_quantity", "<=", $quantity)
            ->where(function ($query) use ($quantity) {
                $query->whereNull("max_quantity")
                    ->orWhere("max_quantity", ">=", $quantity);
            })
            ->orderByDesc("customer_profile_id")
            ->orderByDesc("min_quantity")
            ->first();

        return (float) ($tier?->unit_price ?? $product->default_price);
    }
}

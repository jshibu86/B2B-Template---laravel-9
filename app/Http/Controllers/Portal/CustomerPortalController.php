<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Cart;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CustomerPortalController extends Controller
{
    public function dashboard(Request $request): View
    {
        return view("portal.dashboard", $this->portalData($request));
    }

    public function catalog(Request $request): View
    {
        $data = $this->portalData($request);
        $products = $data["products"];

        if ($search = trim((string) $request->get("search"))) {
            $products = $products->filter(function ($product) use ($search) {
                return str_contains(strtolower($product->name), strtolower($search)) ||
                    str_contains(strtolower($product->sku), strtolower($search)) ||
                    str_contains(strtolower((string) $product->description), strtolower($search));
            });
        }

        if ($type = trim((string) $request->get("type"))) {
            $products = $products->where("product_type", $type);
        }

        if ($availability = trim((string) $request->get("availability"))) {
            if ($availability === "in-stock") {
                $products = $products->filter(fn($product) => $product->stock_quantity > 0 && $product->is_available);
            }
            if ($availability === "low-stock") {
                $products = $products->filter(fn($product) => $product->stock_quantity > 0 && $product->stock_quantity < 20);
            }
        }

        $data["products"] = $products->values();
        $data["catalogTypes"] = $data["products"]->pluck("product_type")->filter()->unique()->values();

        return view("portal.catalog", $data);
    }

    public function cart(Request $request): View
    {
        return view("portal.cart", $this->portalData($request));
    }

    public function orders(Request $request): View
    {
        $data = $this->portalData($request);
        $orders = $data["orders"];

        if ($request->filled("date_from")) {
            $orders = $orders->filter(
                fn($order) => $order->order_date->gte($request->date("date_from"))
            );
        }

        if ($request->filled("date_to")) {
            $orders = $orders->filter(
                fn($order) => $order->order_date->lte($request->date("date_to"))
            );
        }

        if ($orderId = trim((string) $request->get("order_id"))) {
            $orders = $orders->filter(fn($order) => str_contains($order->order_number, $orderId));
        }

        if ($status = trim((string) $request->get("status"))) {
            $orders = $orders->where("status", $status);
        }

        $data["orders"] = $orders->values();

        return view("portal.orders", $data);
    }

    public function invoices(Request $request): View
    {
        return view("portal.invoices", $this->portalData($request));
    }

    public function account(Request $request): View
    {
        return view("portal.account", $this->portalData($request));
    }

    public function support(Request $request): View
    {
        return view("portal.support", $this->portalData($request));
    }

    public function downloadInvoice(Request $request, string $orderNumber)
    {
        $invoice = Invoice::with("order.items", "order.customerProfile.user")
            ->whereHas("order", fn($query) => $query->where("order_number", $orderNumber))
            ->firstOrFail();

        return Pdf::loadView("portal.invoice-pdf", [
            "invoice" => $invoice,
            "order" => $invoice->order,
            "account" => $invoice->order->customerProfile,
        ])->download($invoice->invoice_number . ".pdf");
    }

    public function portalData(Request $request): array
    {
        $user = $request->user();
        $profile = $user->customerProfile()->with("businessCategory")->firstOrFail();
        $timezone = $profile->timezone ?: config("app.timezone", "Asia/Calcutta");
        $now = Carbon::now($timezone);
        $cutoffAt = $now->copy()->setTimeFromTimeString($profile->cutoff_time ?? "14:00:00");
        $locked = $now->greaterThanOrEqualTo($cutoffAt);

        $products = Product::with(["priceTiers" => function ($query) use ($profile) {
                $query->whereNull("customer_profile_id")
                    ->orWhere("customer_profile_id", $profile->id);
            }])
            ->whereHas("businessCategories", function ($query) use ($profile) {
                $query->where("business_categories.id", $profile->business_category_id);
            })
            ->where("is_available", true)
            ->orderBy("name")
            ->get();

        $cart = Cart::firstOrCreate(
            ["customer_profile_id" => $profile->id],
            ["status" => "active"]
        );
        $cart->load("items.product.priceTiers");

        $orders = Order::with(["items", "invoice", "statusHistory"])
            ->where("customer_profile_id", $profile->id)
            ->orderByDesc("order_date")
            ->get();

        $invoices = Invoice::with("order")
            ->whereHas("order", fn($query) => $query->where("customer_profile_id", $profile->id))
            ->latest("issued_at")
            ->get();

        $stats = [
            ["label" => "Pending Orders", "value" => $orders->where("status", "pending")->count()],
            ["label" => "Recent Orders", "value" => $orders->take(5)->count()],
            ["label" => "Open Tickets", "value" => ActivityLog::where("user_id", $user->id)->where("event_type", "support_ticket")->count()],
            ["label" => "Invoices Due", "value" => $invoices->where("status", "issued")->count()],
        ];

        $securityActivities = ActivityLog::where("user_id", $user->id)
            ->latest()
            ->take(8)
            ->get();

        $cartSummary = [
            "items" => $cart->items,
            "subtotal" => (float) $cart->items->sum("line_total"),
            "grand_total" => (float) $cart->items->sum("line_total"),
        ];

        return [
            "profile" => $profile,
            "stats" => $stats,
            "products" => $products,
            "cart" => $cart,
            "cartSummary" => $cartSummary,
            "orders" => $orders,
            "invoices" => $invoices,
            "cutoffDisplay" => $cutoffAt->format("g:i A"),
            "cutoffRemaining" => $locked ? 0 : $now->diffInSeconds($cutoffAt),
            "orderLocked" => $locked,
            "securityActivities" => $securityActivities,
        ];
    }
}

<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\AppSetting;
use App\Models\BusinessCategory;
use App\Models\CustomerProfile;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\ProductPriceTier;
use App\Models\SplitOrderBatch;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminPortalController extends Controller
{
    public function dashboard(): View
    {
        $metrics = [
            ["label" => "Total Orders", "value" => Order::count()],
            ["label" => "Revenue", "value" => "$" . number_format((float) Order::sum("grand_total"), 2)],
            ["label" => "New Customers", "value" => CustomerProfile::count()],
            ["label" => "Available Products", "value" => Product::where("is_available", true)->count()],
        ];

        return view("admin-portal.dashboard", $this->adminData([
            "metrics" => $metrics,
            "orderStatusBreakdown" => Order::selectRaw("status, count(*) as total")->groupBy("status")->pluck("total", "status"),
            "invoiceStatusBreakdown" => Invoice::selectRaw("status, count(*) as total")->groupBy("status")->pluck("total", "status"),
            "recentOrders" => Order::with("customerProfile")->latest()->take(6)->get(),
            "alerts" => [
                "Orders awaiting confirmation: " . Order::where("status", "pending")->count(),
                "Invoices still issued: " . Invoice::where("status", "issued")->count(),
                "Low stock products: " . Product::where("stock_quantity", "<", 20)->count(),
            ],
        ]));
    }

    public function categories(): View
    {
        return view("admin-portal.categories", $this->adminData([
            "categories" => BusinessCategory::withCount(["products", "customers"])->orderBy("name")->get(),
        ]));
    }

    public function createCategory(): View
    {
        return view("admin-portal.categories-create", $this->adminData());
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $request->validate([
            "name" => ["required", "string", "max:120"],
            "description" => ["nullable", "string"],
        ]);

        BusinessCategory::create([
            "name" => $data["name"],
            "slug" => Str::slug($data["name"]) . "-" . Str::lower(Str::random(4)),
            "description" => $data["description"] ?? null,
            "status" => true,
        ]);

        return back()->with("status", "Business category created.");
    }

    public function products(Request $request): View
    {
        $products = Product::with("businessCategories", "priceTiers")->orderBy("name");
        if ($request->filled("search")) {
            $search = $request->get("search");
            $products->where(function ($query) use ($search) {
                $query->where("name", "like", "%{$search}%")
                    ->orWhere("sku", "like", "%{$search}%");
            });
        }

        return view("admin-portal.products", $this->adminData([
            "products" => $products->get(),
            "categories" => BusinessCategory::orderBy("name")->get(),
        ]));
    }

    public function createProduct(): View
    {
        return view("admin-portal.products-create", $this->adminData([
            "categories" => BusinessCategory::orderBy("name")->get(),
        ]));
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $data = $request->validate([
            "name" => ["required", "string", "max:120"],
            "sku" => ["required", "string", "max:60", "unique:products,sku"],
            "description" => ["nullable", "string"],
            "product_type" => ["nullable", "string", "max:80"],
            "unit" => ["required", "string", "max:60"],
            "default_price" => ["required", "numeric", "min:0"],
            "stock_quantity" => ["required", "integer", "min:0"],
            "business_category_ids" => ["array"],
            "image" => ["nullable", "image", "mimes:jpg,jpeg,png,webp", "max:4096"],
        ]);

        $imagePath = null;
        if ($request->hasFile("image")) {
            $imagePath = $request->file("image")->store("products", "public");
        }

        $product = Product::create([
            "name" => $data["name"],
            "slug" => Str::slug($data["name"]) . "-" . Str::lower(Str::random(4)),
            "sku" => $data["sku"],
            "description" => $data["description"] ?? null,
            "product_type" => $data["product_type"] ?? null,
            "unit" => $data["unit"],
            "image_path" => $imagePath,
            "default_price" => $data["default_price"],
            "stock_quantity" => $data["stock_quantity"],
            "is_available" => true,
        ]);

        $product->businessCategories()->sync($request->get("business_category_ids", []));

        return back()->with("status", "Product created.");
    }

    public function customers(Request $request): View
    {
        $customers = CustomerProfile::with("user", "businessCategory", "orders")->orderBy("company_name");
        if ($request->filled("search")) {
            $search = $request->get("search");
            $customers->where(function ($query) use ($search) {
                $query->where("company_name", "like", "%{$search}%")
                    ->orWhere("primary_contact_name", "like", "%{$search}%");
            });
        }

        return view("admin-portal.customers", $this->adminData([
            "customers" => $customers->get(),
            "categories" => BusinessCategory::orderBy("name")->get(),
        ]));
    }

    public function createCustomer(): View
    {
        return view("admin-portal.customers-create", $this->adminData([
            "categories" => BusinessCategory::orderBy("name")->get(),
        ]));
    }

    public function storeCustomer(Request $request): RedirectResponse
    {
        $data = $request->validate([
            "company_name" => ["required", "string", "max:150"],
            "primary_contact_name" => ["required", "string", "max:120"],
            "email" => ["required", "email", "unique:users,email"],
            "business_category_id" => ["required", "exists:business_categories,id"],
            "phone" => ["nullable", "string", "max:40"],
            "cutoff_time" => ["required"],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                "name" => $data["primary_contact_name"],
                "email" => $data["email"],
                "password" => Hash::make("password"),
                "role" => "Customers",
                "status" => true,
            ]);

            CustomerProfile::create([
                "user_id" => $user->id,
                "business_category_id" => $data["business_category_id"],
                "company_name" => $data["company_name"],
                "primary_contact_name" => $data["primary_contact_name"],
                "phone" => $data["phone"] ?? null,
                "cutoff_time" => $data["cutoff_time"],
                "timezone" => config("app.timezone", "Asia/Calcutta"),
                "currency_code" => "USD",
                "is_active" => true,
                "onboarded_at" => now(),
            ]);
        });

        return back()->with("status", "Customer account created with default password `password`.");
    }

    public function pricing(): View
    {
        return view("admin-portal.pricing", $this->adminData([
            "tiers" => ProductPriceTier::with("product", "customerProfile")->orderBy("product_id")->orderBy("min_quantity")->get(),
            "products" => Product::orderBy("name")->get(),
            "customers" => CustomerProfile::orderBy("company_name")->get(),
        ]));
    }

    public function createPricing(): View
    {
        return view("admin-portal.pricing-create", $this->adminData([
            "products" => Product::orderBy("name")->get(),
            "customers" => CustomerProfile::orderBy("company_name")->get(),
        ]));
    }

    public function storePricing(Request $request): RedirectResponse
    {
        $data = $request->validate([
            "product_id" => ["required", "exists:products,id"],
            "customer_profile_id" => ["nullable", "exists:customer_profiles,id"],
            "min_quantity" => ["required", "integer", "min:1"],
            "max_quantity" => ["nullable", "integer", "min:1"],
            "unit_price" => ["required", "numeric", "min:0"],
            "discount_percent" => ["nullable", "numeric", "min:0"],
        ]);

        ProductPriceTier::create([
            "product_id" => $data["product_id"],
            "customer_profile_id" => $data["customer_profile_id"] ?? null,
            "min_quantity" => $data["min_quantity"],
            "max_quantity" => $data["max_quantity"] ?? null,
            "unit_price" => $data["unit_price"],
            "discount_percent" => $data["discount_percent"] ?? 0,
        ]);

        return back()->with("status", "Pricing tier created.");
    }

    public function cutoff(): View
    {
        return view("admin-portal.cutoff", $this->adminData([
            "globalCutoffTime" => AppSetting::get("global_cutoff_time", "14:00:00"),
            "disabledOrderDates" => json_decode(AppSetting::get("disabled_order_dates", "[]"), true),
            "customers" => CustomerProfile::with("user")->orderBy("company_name")->get(),
        ]));
    }

    public function updateCutoff(Request $request): RedirectResponse
    {
        $data = $request->validate([
            "global_cutoff_time" => ["required"],
            "disabled_order_dates" => ["nullable", "string"],
        ]);

        AppSetting::putValue("global_cutoff_time", $data["global_cutoff_time"]);
        AppSetting::putValue(
            "disabled_order_dates",
            array_values(array_filter(array_map("trim", explode(",", (string) ($data["disabled_order_dates"] ?? "")))))
        );

        return back()->with("status", "Cut-off settings updated.");
    }

    public function orders(Request $request): View
    {
        $orders = Order::with(["customerProfile.user", "items", "statusHistory", "splitBatches"])->latest();

        if ($request->filled("status")) {
            $orders->where("status", $request->get("status"));
        }

        if ($request->filled("search")) {
            $search = $request->get("search");
            $orders->where(function ($query) use ($search) {
                $query->where("order_number", "like", "%{$search}%")
                    ->orWhereHas("customerProfile", fn($customer) => $customer->where("company_name", "like", "%{$search}%"));
            });
        }

        return view("admin-portal.orders", $this->adminData([
            "orders" => $orders->get(),
        ]));
    }

    public function updateOrder(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            "status" => ["required", "string"],
            "notes" => ["nullable", "string"],
        ]);

        $order->update([
            "status" => $data["status"],
            "notes" => $data["notes"] ?? $order->notes,
        ]);

        OrderStatusHistory::create([
            "order_id" => $order->id,
            "status" => $data["status"],
            "label" => ucfirst($data["status"]),
            "notes" => $data["notes"] ?? null,
            "changed_by" => request()->user()->id,
            "changed_at" => now(),
        ]);

        ActivityLog::create([
            "user_id" => request()->user()->id,
            "event_type" => "admin_order_update",
            "description" => "Updated order {$order->order_number} to {$data["status"]}.",
            "ip_address" => request()->ip(),
            "user_agent" => (string) request()->userAgent(),
            "meta" => ["order_id" => $order->id],
        ]);

        return back()->with("status", "Order updated.");
    }

    public function splitOrders(): View
    {
        return view("admin-portal.split-orders", $this->adminData([
            "orders" => Order::with("splitBatches", "customerProfile")->where("is_split", true)->latest()->get(),
        ]));
    }

    public function invoices(Request $request): View
    {
        return view("admin-portal.invoices", $this->adminData([
            "invoices" => Invoice::with("order.customerProfile")->latest()->get(),
        ]));
    }

    public function updateInvoice(Request $request, Invoice $invoice): RedirectResponse
    {
        $data = $request->validate([
            "status" => ["required", "string"],
            "notes" => ["nullable", "string"],
        ]);

        $invoice->update([
            "status" => $data["status"],
            "notes" => $data["notes"] ?? $invoice->notes,
        ]);

        ActivityLog::create([
            "user_id" => request()->user()->id,
            "event_type" => "admin_invoice_update",
            "description" => "Updated invoice {$invoice->invoice_number} to {$data["status"]}.",
            "ip_address" => request()->ip(),
            "user_agent" => (string) request()->userAgent(),
            "meta" => ["invoice_id" => $invoice->id],
        ]);

        return back()->with("status", "Invoice updated.");
    }

    public function reports(): View
    {
        $orders = Order::with("customerProfile", "items.product")->get();

        return view("admin-portal.reports", $this->adminData([
            "dailyRevenue" => Order::selectRaw("order_date, sum(grand_total) as total")->groupBy("order_date")->orderByDesc("order_date")->get(),
            "customerPerformance" => CustomerProfile::withCount("orders")->withSum("orders", "grand_total")->get(),
            "productPerformance" => Product::withCount("orderItems")->withSum("orderItems", "quantity")->get(),
            "aov" => $orders->count() ? round($orders->avg("grand_total"), 2) : 0,
            "repeatRate" => CustomerProfile::has("orders", ">", 1)->count(),
        ]));
    }

    private function adminData(array $data = []): array
    {
        return $data + [
            "adminNav" => [
                ["label" => "Dashboard", "route" => "admin-portal.dashboard"],
                ["label" => "Business Categories", "route" => "admin-portal.categories"],
                ["label" => "Products", "route" => "admin-portal.products"],
                ["label" => "Customers", "route" => "admin-portal.customers"],
                ["label" => "Pricing", "route" => "admin-portal.pricing"],
                ["label" => "Cut-off Config", "route" => "admin-portal.cutoff"],
                ["label" => "Orders", "route" => "admin-portal.orders"],
                ["label" => "Split Orders", "route" => "admin-portal.split-orders"],
                ["label" => "Invoices", "route" => "admin-portal.invoices"],
                ["label" => "Reports", "route" => "admin-portal.reports"],
            ],
            "auditLogs" => ActivityLog::latest()->take(8)->get(),
        ];
    }
}

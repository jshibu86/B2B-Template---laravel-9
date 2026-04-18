<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Portal\AdminPortalController;
use App\Http\Controllers\Portal\CustomerPortalActionController;
use App\Http\Controllers\Portal\CustomerPortalController;
use App\Http\Controllers\Portal\PortalAccessController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::middleware("guest")->group(function () {
    Route::get("/", function () {
        return redirect()->route("login");
    });
    Route::get("/login", [\App\Http\Controllers\Auth\LoginController::class, "showLoginForm"])->name("login");
    Route::post("/login", [\App\Http\Controllers\Auth\LoginController::class, "login"])->name("login.attempt");
    Route::get("/forgot-password", [ForgotPasswordController::class, "showLinkRequestForm"])->name("password.request");
    Route::post("/forgot-password", [ForgotPasswordController::class, "sendResetLinkEmail"])->name("password.email");
    Route::get("/reset-password/{token}", [ForgotPasswordController::class, "showResetForm"])->name("password.reset");
    Route::post("/reset-password", [ForgotPasswordController::class, "reset"])->name("password.update");
});

Route::middleware(["auth"])->get("/home", [PortalAccessController::class, "home"])
    ->name("portal.home");

Route::post("/logout", function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route("login");
})->middleware("auth")->name("logout");

Route::prefix("customer-portal")
    ->middleware(["auth", "customer.portal"])
    ->name("customer-portal.")
    ->group(function () {
        Route::get("/", [CustomerPortalController::class, "dashboard"])->name("dashboard");
        Route::get("/catalog", [CustomerPortalController::class, "catalog"])->name("catalog");
        Route::get("/cart", [CustomerPortalController::class, "cart"])->name("cart");
        Route::get("/orders", [CustomerPortalController::class, "orders"])->name("orders");
        Route::get("/invoices", [CustomerPortalController::class, "invoices"])->name("invoices");
        Route::get("/account", [CustomerPortalController::class, "account"])->name("account");
        Route::get("/support", [CustomerPortalController::class, "support"])->name("support");
        Route::get("/invoices/{orderNumber}/download", [CustomerPortalController::class, "downloadInvoice"])
            ->name("invoices.download");

        Route::get("/async/stats", [CustomerPortalActionController::class, "stats"])->name("async.stats");
        Route::post("/async/preferences", [CustomerPortalActionController::class, "preferences"])->name("async.preferences");
        Route::post("/async/tickets", [CustomerPortalActionController::class, "tickets"])->name("async.tickets");
        Route::post("/cart/add", [CustomerPortalActionController::class, "addToCart"])->name("cart.add");
        Route::post("/cart/update", [CustomerPortalActionController::class, "updateCart"])->name("cart.update");
        Route::post("/cart/remove", [CustomerPortalActionController::class, "removeCartItem"])->name("cart.remove");
        Route::post("/cart/clear", [CustomerPortalActionController::class, "clearCart"])->name("cart.clear");
        Route::post("/checkout", [CustomerPortalActionController::class, "checkout"])->name("checkout");
        Route::post("/orders/{orderNumber}/reorder", [CustomerPortalActionController::class, "reorder"])
            ->name("orders.reorder");
    });

Route::prefix("admin-portal")
    ->middleware(["auth", "admin.portal"])
    ->name("admin-portal.")
    ->group(function () {
        Route::get("/", [AdminPortalController::class, "dashboard"])->name("dashboard");
        Route::get("/categories", [AdminPortalController::class, "categories"])->name("categories");
        Route::get("/categories/create", [AdminPortalController::class, "createCategory"])->name("categories.create");
        Route::post("/categories", [AdminPortalController::class, "storeCategory"])->name("categories.store");
        Route::get("/products", [AdminPortalController::class, "products"])->name("products");
        Route::get("/products/create", [AdminPortalController::class, "createProduct"])->name("products.create");
        Route::post("/products", [AdminPortalController::class, "storeProduct"])->name("products.store");
        Route::get("/customers", [AdminPortalController::class, "customers"])->name("customers");
        Route::get("/customers/create", [AdminPortalController::class, "createCustomer"])->name("customers.create");
        Route::post("/customers", [AdminPortalController::class, "storeCustomer"])->name("customers.store");
        Route::get("/pricing", [AdminPortalController::class, "pricing"])->name("pricing");
        Route::get("/pricing/create", [AdminPortalController::class, "createPricing"])->name("pricing.create");
        Route::post("/pricing", [AdminPortalController::class, "storePricing"])->name("pricing.store");
        Route::get("/cutoff", [AdminPortalController::class, "cutoff"])->name("cutoff");
        Route::post("/cutoff", [AdminPortalController::class, "updateCutoff"])->name("cutoff.update");
        Route::get("/orders", [AdminPortalController::class, "orders"])->name("orders");
        Route::post("/orders/{order}", [AdminPortalController::class, "updateOrder"])->name("orders.update");
        Route::get("/split-orders", [AdminPortalController::class, "splitOrders"])->name("split-orders");
        Route::get("/invoices", [AdminPortalController::class, "invoices"])->name("invoices");
        Route::post("/invoices/{invoice}", [AdminPortalController::class, "updateInvoice"])->name("invoices.update");
        Route::get("/reports", [AdminPortalController::class, "reports"])->name("reports");
    });

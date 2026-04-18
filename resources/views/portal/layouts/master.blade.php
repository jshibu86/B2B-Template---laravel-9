<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield("title", "B2B Customer Portal")</title>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <style>
        :root { --bg:#f4f7fb; --surface:#fff; --text:#132238; --muted:#64748b; --line:#e2e8f0; --primary:#1d4ed8; --nav:#0f172a; --success:#059669; --warn:#d97706; }
        body { margin:0; font-family:"Segoe UI",sans-serif; background:var(--bg); color:var(--text); }
        a { color:inherit; text-decoration:none; }
        .shell { display:grid; grid-template-columns:270px 1fr; min-height:100vh; }
        .sidebar { background:var(--nav); color:#fff; padding:24px; }
        .brand { margin-bottom:24px; }
        .nav a { display:block; padding:12px 14px; border-radius:12px; margin-bottom:8px; color:#cbd5e1; }
        .nav a.active, .nav a:hover { background:rgba(96,165,250,.16); color:#fff; }
        .main { padding:24px; }
        .top { display:flex; justify-content:space-between; gap:16px; align-items:flex-start; margin-bottom:20px; }
        .grid { display:grid; gap:18px; }
        .metrics { grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); }
        .two { grid-template-columns:repeat(auto-fit,minmax(320px,1fr)); }
        .three { grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); }
        .card { background:var(--surface); border:1px solid var(--line); border-radius:20px; padding:20px; box-shadow:0 12px 30px rgba(15,23,42,.05); }
        .muted { color:var(--muted); }
        .button { background:var(--primary); color:#fff; border:0; border-radius:12px; padding:10px 14px; cursor:pointer; }
        .button.secondary { background:#e2e8f0; color:#132238; }
        .tag { display:inline-block; padding:6px 10px; border-radius:999px; background:#eff6ff; color:var(--primary); font-size:12px; font-weight:600; }
        .tag.success { color:var(--success); background:#ecfdf5; }
        .tag.warn { color:var(--warn); background:#fff7ed; }
        .tag.neutral { color:#475569; background:#f1f5f9; }
        .row { display:flex; justify-content:space-between; gap:12px; align-items:center; }
        .stack > * + * { margin-top:12px; }
        table { width:100%; border-collapse:collapse; }
        th, td { text-align:left; padding:12px; border-bottom:1px solid var(--line); vertical-align:top; }
        th { color:var(--muted); font-size:12px; text-transform:uppercase; letter-spacing:.05em; }
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_processing,
        .dataTables_wrapper .dataTables_paginate { color:var(--text) !important; }
        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            background:#fff; color:#132238; border:1px solid var(--line); border-radius:8px; padding:6px 8px;
        }
        button.dt-button, div.dt-button, a.dt-button {
            background:#1d4ed8 !important; color:#fff !important; border:0 !important; border-radius:10px !important; padding:8px 12px !important;
        }
        input, select, textarea { width:100%; padding:12px; border:1px solid var(--line); border-radius:12px; }
        form.inline { display:inline; }
        .flash { padding:12px 14px; background:#ecfdf5; color:#166534; border:1px solid #bbf7d0; border-radius:12px; margin-bottom:16px; }
        .errors { padding:12px 14px; background:#fef2f2; color:#b91c1c; border:1px solid #fecaca; border-radius:12px; margin-bottom:16px; }
        @media (max-width: 920px) { .shell { grid-template-columns:1fr; } }
    </style>
</head>
<body>
    <div class="shell">
        <aside class="sidebar">
            <div class="brand">
                <h2 style="margin:0;">B2B Template</h2>
                <p style="margin:6px 0 0;color:#94a3b8;">{{ $profile->company_name ?? "Customer Portal" }}</p>
            </div>
            <nav class="nav">
                <a href="{{ route("customer-portal.dashboard") }}" class="{{ request()->routeIs("customer-portal.dashboard") ? "active" : "" }}">Dashboard</a>
                <a href="{{ route("customer-portal.catalog") }}" class="{{ request()->routeIs("customer-portal.catalog") ? "active" : "" }}">Catalog</a>
                <a href="{{ route("customer-portal.cart") }}" class="{{ request()->routeIs("customer-portal.cart") ? "active" : "" }}">Cart</a>
                <a href="{{ route("customer-portal.orders") }}" class="{{ request()->routeIs("customer-portal.orders") ? "active" : "" }}">Orders</a>
                <a href="{{ route("customer-portal.invoices") }}" class="{{ request()->routeIs("customer-portal.invoices") ? "active" : "" }}">Invoices</a>
                <a href="{{ route("customer-portal.account") }}" class="{{ request()->routeIs("customer-portal.account") ? "active" : "" }}">Account</a>
                <a href="{{ route("customer-portal.support") }}" class="{{ request()->routeIs("customer-portal.support") ? "active" : "" }}">Support</a>
            </nav>
            <div class="card" style="margin-top:18px;background:rgba(255,255,255,.05);border-color:rgba(255,255,255,.08);color:#fff;">
                <strong>Cut-off</strong>
                <p style="margin:8px 0 0;color:#cbd5e1;">Orders close daily at {{ $cutoffDisplay ?? "2:00 PM" }}.</p>
            </div>
        </aside>
        <main class="main">
            <div class="top">
                <div>
                    <h1 style="margin:0;">@yield("heading")</h1>
                    <p class="muted" style="margin:6px 0 0;">@yield("subheading")</p>
                </div>
                <div class="row">
                    <span class="tag {{ ($orderLocked ?? false) ? 'warn' : 'success' }}">{{ ($orderLocked ?? false) ? 'Order Locked' : 'Open For Ordering' }}</span>
                    <form method="post" action="{{ route("logout") }}">
                        @csrf
                        <button class="button secondary" type="submit">Logout</button>
                    </form>
                </div>
            </div>

            @if (session("status"))
                <div class="flash">{{ session("status") }}</div>
            @endif

            @if ($errors->any())
                <div class="errors">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @yield("content")
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            if (!window.jQuery || !window.jQuery.fn.DataTable) return;

            document.querySelectorAll("[data-datatable]").forEach(function (table) {
                window.jQuery(table).DataTable({
                    pageLength: 10,
                    responsive: true,
                    dom: "Bfrtip",
                    buttons: ["copy", "csv", "excel", "pdf", "print"]
                });
            });
        });
    </script>
</body>
</html>

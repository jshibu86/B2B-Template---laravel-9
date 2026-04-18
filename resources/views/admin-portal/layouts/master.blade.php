<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield("title", "Admin Panel")</title>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <style>
        body { margin:0; font-family:"Segoe UI",sans-serif; background:#0b1220; color:#eff6ff; }
        a { color:inherit; text-decoration:none; }
        .shell { display:grid; grid-template-columns:280px 1fr; min-height:100vh; }
        .sidebar { background:#08101d; padding:24px; border-right:1px solid rgba(148,163,184,.12); }
        .brand h2 { margin:0; }
        .brand p { margin:6px 0 0; color:#94a3b8; }
        .nav { margin-top:20px; display:grid; gap:8px; }
        .nav a { padding:12px 14px; border-radius:12px; color:#cbd5e1; }
        .nav a.active, .nav a:hover { background:rgba(96,165,250,.14); color:#fff; }
        .main { padding:24px; }
        .top { display:flex; justify-content:space-between; gap:12px; align-items:flex-start; margin-bottom:18px; }
        .grid { display:grid; gap:18px; }
        .metrics { grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); }
        .two { grid-template-columns:repeat(auto-fit,minmax(320px,1fr)); }
        .three { grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); }
        .card { background:rgba(15,23,42,.9); border:1px solid rgba(148,163,184,.16); border-radius:20px; padding:20px; }
        .muted { color:#94a3b8; }
        .button { background:#1d4ed8; color:#fff; border:0; border-radius:12px; padding:10px 14px; cursor:pointer; }
        .button.secondary { background:#334155; }
        .row { display:flex; justify-content:space-between; gap:12px; align-items:center; }
        input, select, textarea { width:100%; padding:12px; border-radius:12px; border:1px solid rgba(148,163,184,.18); background:#0f172a; color:#eff6ff; }
        table { width:100%; border-collapse:collapse; }
        th, td { text-align:left; padding:12px; border-bottom:1px solid rgba(148,163,184,.12); vertical-align:top; }
        th { color:#94a3b8; font-size:12px; text-transform:uppercase; letter-spacing:.05em; }
        table.dataTable thead th,
        table.dataTable tbody td { color:#eff6ff !important; background:#0f172a; }
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_processing,
        .dataTables_wrapper .dataTables_paginate { color:#cbd5e1 !important; }
        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            background:#0b1220; color:#eff6ff; border:1px solid rgba(148,163,184,.18); border-radius:8px; padding:6px 8px;
        }
        button.dt-button, div.dt-button, a.dt-button {
            background:#1d4ed8 !important; color:#fff !important; border:0 !important; border-radius:10px !important; padding:8px 12px !important;
        }
        .flash { padding:12px 14px; background:#052e16; color:#bbf7d0; border:1px solid #166534; border-radius:12px; margin-bottom:16px; }
        .errors { padding:12px 14px; background:#450a0a; color:#fecaca; border:1px solid #7f1d1d; border-radius:12px; margin-bottom:16px; }
        @media (max-width: 980px) { .shell { grid-template-columns:1fr; } }
    </style>
</head>
<body>
    <div class="shell">
        <aside class="sidebar">
            <div class="brand">
                <h2>Admin Panel</h2>
                <p>Manage the complete B2B workflow</p>
            </div>
            <nav class="nav">
                @foreach ($adminNav as $item)
                    <a href="{{ route($item["route"]) }}" class="{{ request()->routeIs($item["route"]) ? "active" : "" }}">{{ $item["label"] }}</a>
                @endforeach
            </nav>
        </aside>
        <main class="main">
            <div class="top">
                <div>
                    <h1 style="margin:0;">@yield("heading")</h1>
                    <p class="muted" style="margin:6px 0 0;">@yield("subheading")</p>
                </div>
                <form method="post" action="{{ route("logout") }}">
                    @csrf
                    <button class="button secondary" type="submit">Logout</button>
                </form>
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

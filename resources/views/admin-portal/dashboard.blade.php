@extends("admin-portal.layouts.master")

@section("title", "Admin Dashboard")
@section("heading", "Dashboard")
@section("subheading", "Overview of orders, revenue, customers, products, alerts, and operational status.")

@section("content")
    <div class="grid metrics">
        @foreach ($metrics as $metric)
            <div class="card">
                <div class="muted">{{ $metric["label"] }}</div>
                <h2>{{ $metric["value"] }}</h2>
            </div>
        @endforeach
    </div>

    <div class="grid two" style="margin-top:18px;">
        <div class="card">
            <h3>Order status</h3>
            @foreach ($orderStatusBreakdown as $status => $total)
                <div class="row">
                    <span>{{ ucfirst($status) }}</span>
                    <strong>{{ $total }}</strong>
                </div>
            @endforeach
        </div>
        <div class="card">
            <h3>Invoice status</h3>
            @foreach ($invoiceStatusBreakdown as $status => $total)
                <div class="row">
                    <span>{{ ucfirst($status) }}</span>
                    <strong>{{ $total }}</strong>
                </div>
            @endforeach
        </div>
    </div>

    <div class="grid two" style="margin-top:18px;">
        <div class="card">
            <h3>Alerts</h3>
            @foreach ($alerts as $alert)
                <div class="muted" style="padding:10px 0;border-bottom:1px solid rgba(148,163,184,.12);">{{ $alert }}</div>
            @endforeach
        </div>
        <div class="card">
            <h3>Recent orders</h3>
            @foreach ($recentOrders as $order)
                <div class="row" style="padding:10px 0;border-bottom:1px solid rgba(148,163,184,.12);">
                    <div>
                        <strong>{{ $order->order_number }}</strong>
                        <div class="muted">{{ $order->customerProfile->company_name }}</div>
                    </div>
                    <div>${{ number_format($order->grand_total, 2) }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card" style="margin-top:18px;">
        <h3>Admin audit logs</h3>
        @forelse ($auditLogs as $log)
            <div style="padding:10px 0;border-bottom:1px solid rgba(148,163,184,.12);">
                <strong>{{ ucwords(str_replace("_", " ", $log->event_type)) }}</strong>
                <div class="muted">{{ $log->description }}</div>
            </div>
        @empty
            <p class="muted">No audit logs yet.</p>
        @endforelse
    </div>
@endsection

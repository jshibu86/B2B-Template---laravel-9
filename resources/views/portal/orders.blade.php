@extends("portal.layouts.master")

@section("title", "Orders")
@section("heading", "Order History & Tracking")
@section("subheading", "Search past orders, filter by date and status, review item details, and reorder quickly.")

@section("content")
    <div class="card">
        <form method="get" class="grid three">
            <input type="text" name="order_id" value="{{ request("order_id") }}" placeholder="Search by order ID">
            <select name="status">
                <option value="">All statuses</option>
                @foreach (["pending","confirmed","processing","delivered","cancelled"] as $status)
                    <option value="{{ $status }}" @selected(request("status") === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <input type="date" name="date_from" value="{{ request("date_from") }}">
            <input type="date" name="date_to" value="{{ request("date_to") }}">
            <button class="button" type="submit">Filter</button>
        </form>
    </div>

    <div class="card" style="margin-top:18px;">
        <table data-datatable>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th>Invoice</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr>
                        <td>{{ $order->order_number }}</td>
                        <td>{{ $order->order_date->format("d M Y") }}</td>
                        <td>{{ ucfirst($order->status) }}</td>
                        <td>${{ number_format($order->grand_total, 2) }}</td>
                        <td>{{ $order->invoice?->invoice_number ?? "-" }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @forelse ($orders as $order)
        <div class="card" style="margin-top:18px;">
            <div class="row">
                <div>
                    <strong>{{ $order->order_number }}</strong>
                    <div class="muted">{{ $order->order_date->format("d M Y") }} | Cut-off {{ optional($order->cutoff_at)->format("d M Y h:i A") }}</div>
                </div>
                <div>
                    <span class="tag neutral">{{ ucfirst($order->status) }}</span>
                </div>
            </div>

            <div class="grid two" style="margin-top:16px;">
                <div>
                    <h4 style="margin-top:0;">Order items</h4>
                    @foreach ($order->items as $item)
                        <div style="padding:8px 0;border-bottom:1px solid #e2e8f0;">
                            <strong>{{ $item->product_name }}</strong>
                            <div class="muted">{{ $item->sku }} | {{ $item->quantity }} x ${{ number_format($item->unit_price, 2) }} = ${{ number_format($item->line_total, 2) }}</div>
                        </div>
                    @endforeach
                </div>
                <div>
                    <h4 style="margin-top:0;">Order timeline</h4>
                    @forelse ($order->statusHistory as $history)
                        <div style="padding:8px 0;border-bottom:1px solid #e2e8f0;">
                            <strong>{{ $history->label }}</strong>
                            <div class="muted">{{ optional($history->changed_at)->format("d M Y h:i A") }}</div>
                            <div class="muted">{{ $history->notes }}</div>
                        </div>
                    @empty
                        <div class="muted">No timeline entries available.</div>
                    @endforelse
                </div>
            </div>

            <div class="row" style="margin-top:16px;">
                <div>
                    <div class="muted">Grand total</div>
                    <strong>${{ number_format($order->grand_total, 2) }}</strong>
                </div>
                <div style="display:flex;gap:8px;">
                    @if ($order->invoice)
                        <a class="button secondary" href="{{ route("customer-portal.invoices.download", $order->order_number) }}">Download Invoice</a>
                    @endif
                    <form method="post" action="{{ route("customer-portal.orders.reorder", $order->order_number) }}">
                        @csrf
                        <button class="button secondary" type="submit">Reorder</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="card" style="margin-top:18px;">
            <p class="muted">No orders found.</p>
        </div>
    @endforelse
@endsection

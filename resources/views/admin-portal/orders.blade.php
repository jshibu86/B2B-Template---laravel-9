@extends("admin-portal.layouts.master")

@section("title", "Orders")
@section("heading", "Order Management")
@section("subheading", "Filter orders, update statuses, add notes, and review order timelines.")

@section("content")
    <div class="card">
        <form method="get" class="grid three">
            <input type="text" name="search" value="{{ request("search") }}" placeholder="Search by order or customer">
            <select name="status">
                <option value="">All statuses</option>
                @foreach (["pending","confirmed","processing","delivered","cancelled"] as $status)
                    <option value="{{ $status }}" @selected(request("status") === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <button class="button" type="submit">Filter</button>
        </form>
    </div>

    @foreach ($orders as $order)
        <div class="card" style="margin-top:18px;">
            <div class="row">
                <div>
                    <strong>{{ $order->order_number }}</strong>
                    <div class="muted">{{ $order->customerProfile->company_name }} | {{ $order->order_date->format("d M Y") }}</div>
                </div>
                <div>${{ number_format($order->grand_total, 2) }}</div>
            </div>

            <div class="grid two" style="margin-top:16px;">
                <div>
                    <h4>Items</h4>
                    @foreach ($order->items as $item)
                        <div class="muted">{{ $item->product_name }} | {{ $item->quantity }} x ${{ number_format($item->unit_price, 2) }}</div>
                    @endforeach
                </div>
                <div>
                    <h4>Timeline</h4>
                    @foreach ($order->statusHistory as $history)
                        <div class="muted">{{ $history->label }} - {{ optional($history->changed_at)->format("d M Y h:i A") }}</div>
                    @endforeach
                </div>
            </div>

            <form method="post" action="{{ route("admin-portal.orders.update", $order) }}" class="grid two" style="margin-top:16px;">
                @csrf
                <select name="status">
                    @foreach (["pending","confirmed","processing","delivered","cancelled"] as $status)
                        <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <input type="text" name="notes" value="{{ $order->notes }}" placeholder="Internal notes">
                <button class="button" type="submit">Update Order</button>
            </form>
        </div>
    @endforeach
@endsection

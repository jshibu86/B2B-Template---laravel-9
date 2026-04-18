@extends("admin-portal.layouts.master")

@section("title", "Reports")
@section("heading", "Reporting & Analytics")
@section("subheading", "Daily revenue, customer performance, product performance, AOV, and repeat-rate tracking.")

@section("content")
    <div class="grid metrics">
        <div class="card">
            <div class="muted">Average Order Value</div>
            <h2>${{ number_format($aov, 2) }}</h2>
        </div>
        <div class="card">
            <div class="muted">Repeat Customer Count</div>
            <h2>{{ $repeatRate }}</h2>
        </div>
    </div>

    <div class="grid two" style="margin-top:18px;">
        <div class="card">
            <h3>Daily revenue</h3>
            <table data-datatable>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dailyRevenue as $day)
                        <tr>
                            <td>{{ \Illuminate\Support\Carbon::parse($day->order_date)->format("d M Y") }}</td>
                            <td>${{ number_format($day->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card">
            <h3>Customer performance</h3>
            <table data-datatable>
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Orders</th>
                        <th>Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($customerPerformance as $customer)
                        <tr>
                            <td>{{ $customer->company_name }}</td>
                            <td>{{ $customer->orders_count }}</td>
                            <td>${{ number_format($customer->orders_sum_grand_total ?? 0, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card" style="margin-top:18px;">
        <h3>Product performance</h3>
        <table data-datatable>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Order Lines</th>
                    <th>Qty Sold</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($productPerformance as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->order_items_count }}</td>
                        <td>{{ $product->order_items_sum_quantity ?? 0 }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

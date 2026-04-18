@extends("admin-portal.layouts.master")

@section("title", "Pricing")
@section("heading", "Pricing Configuration")
@section("subheading", "Manage tier-based pricing rules by product and optional customer-specific overrides.")

@section("content")
    <div class="card">
        <div class="row" style="margin-bottom:16px;">
            <h3 style="margin:0;">Pricing matrix</h3>
            <a class="button" href="{{ route("admin-portal.pricing.create") }}">Add New Pricing Tier</a>
        </div>
            <table data-datatable>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Customer</th>
                        <th>Min Qty</th>
                        <th>Max Qty</th>
                        <th>Unit Price</th>
                        <th>Discount %</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tiers as $tier)
                        <tr>
                            <td>{{ $tier->product->name }}</td>
                            <td>{{ $tier->customerProfile?->company_name ?? "Global" }}</td>
                            <td>{{ $tier->min_quantity }}</td>
                            <td>{{ $tier->max_quantity ?? "+" }}</td>
                            <td>${{ number_format($tier->unit_price, 2) }}</td>
                            <td>{{ number_format($tier->discount_percent, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
    </div>
@endsection

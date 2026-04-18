@extends("admin-portal.layouts.master")

@section("title", "Create Pricing Tier")
@section("heading", "Create Pricing Tier")
@section("subheading", "Add global or customer-specific tier pricing for a product.")

@section("content")
    <div class="card">
        <div class="row" style="margin-bottom:16px;">
            <h3 style="margin:0;">New pricing tier</h3>
            <a class="button secondary" href="{{ route("admin-portal.pricing") }}">Back to List</a>
        </div>
        <form method="post" action="{{ route("admin-portal.pricing.store") }}" class="grid">
            @csrf
            <select name="product_id">
                @foreach ($products as $product)
                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                @endforeach
            </select>
            <select name="customer_profile_id">
                <option value="">Global tier</option>
                @foreach ($customers as $customer)
                    <option value="{{ $customer->id }}">{{ $customer->company_name }}</option>
                @endforeach
            </select>
            <input type="number" name="min_quantity" placeholder="Min quantity">
            <input type="number" name="max_quantity" placeholder="Max quantity">
            <input type="number" step="0.01" name="unit_price" placeholder="Unit price">
            <input type="number" step="0.01" name="discount_percent" placeholder="Discount percent">
            <button class="button" type="submit">Save Tier</button>
        </form>
    </div>
@endsection

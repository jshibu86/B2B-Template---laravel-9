@extends("portal.layouts.master")

@section("title", "Catalog")
@section("heading", "Product Catalog")
@section("subheading", "Search, filter, review stock, and add assigned category products with tier pricing.")

@section("content")
    <div class="card">
        <form method="get" class="grid three">
            <input type="text" name="search" value="{{ request("search") }}" placeholder="Search by product name or SKU">
            <select name="type">
                <option value="">All product types</option>
                @foreach ($catalogTypes as $type)
                    <option value="{{ $type }}" @selected(request("type") === $type)>{{ $type }}</option>
                @endforeach
            </select>
            <select name="availability">
                <option value="">All availability</option>
                <option value="in-stock" @selected(request("availability") === "in-stock")>In stock</option>
                <option value="low-stock" @selected(request("availability") === "low-stock")>Low stock</option>
            </select>
            <div class="row" style="grid-column:1/-1;">
                <button class="button" type="submit">Apply Filters</button>
                <a class="button secondary" href="{{ route("customer-portal.catalog") }}">Reset</a>
            </div>
        </form>
    </div>

    <div class="grid two" style="margin-top:18px;">
        @forelse ($products as $product)
            <div class="card">
                @if ($product->image_url)
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="width:100%;height:180px;object-fit:cover;border-radius:16px;margin-bottom:14px;">
                @endif
                <div class="row">
                    <div>
                        <h3 style="margin:0;">{{ $product->name }}</h3>
                        <div class="muted">{{ $product->sku }} | {{ $product->unit }}</div>
                    </div>
                    <span class="tag {{ $product->stock_quantity < 20 ? 'warn' : 'success' }}">
                        {{ $product->stock_quantity < 20 ? 'Low Stock' : 'In Stock' }}
                    </span>
                </div>

                <p class="muted">{{ $product->description }}</p>
                <p><strong>Available stock:</strong> {{ $product->stock_quantity }}</p>

                <div class="stack">
                    <strong>Tier pricing</strong>
                    @foreach ($product->priceTiers as $tier)
                        <div class="muted">
                            {{ $tier->min_quantity }}{{ $tier->max_quantity ? ' - ' . $tier->max_quantity : '+' }}
                            units = ${{ number_format($tier->unit_price, 2) }}
                        </div>
                    @endforeach
                </div>

                <form method="post" action="{{ route("customer-portal.cart.add") }}" style="margin-top:16px;">
                    @csrf
                    <input type="hidden" name="sku" value="{{ $product->sku }}">
                    <div class="grid three">
                        <input type="number" name="quantity" min="1" value="1">
                        <button class="button" type="submit">Add to Cart</button>
                    </div>
                </form>
            </div>
        @empty
            <div class="card">
                <p class="muted">No products matched your filters.</p>
            </div>
        @endforelse
    </div>
@endsection

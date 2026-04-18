@extends("portal.layouts.master")

@section("title", "Cart")
@section("heading", "Shopping Cart")
@section("subheading", "Edit quantities, review running totals, clear the cart, and create a daily order.")

@section("content")
    <div class="grid two">
        <div class="card">
            <h3 style="margin-top:0;">Cart items</h3>
            @forelse ($cart->items as $item)
                <div class="row" style="padding:12px 0;border-bottom:1px solid #e2e8f0;">
                    <div>
                        <strong>{{ $item->product->name }}</strong>
                        <div class="muted">{{ $item->product->sku }} | ${{ number_format($item->unit_price, 2) }} each</div>
                        <div class="muted">Line total: ${{ number_format($item->line_total, 2) }}</div>
                    </div>
                    <div>
                        <form method="post" action="{{ route("customer-portal.cart.update") }}" class="inline">
                            @csrf
                            <input type="hidden" name="item_id" value="{{ $item->id }}">
                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" style="width:80px;">
                            <button class="button secondary" type="submit">Update</button>
                        </form>
                        <form method="post" action="{{ route("customer-portal.cart.remove") }}" class="inline" style="margin-left:8px;">
                            @csrf
                            <input type="hidden" name="item_id" value="{{ $item->id }}">
                            <button class="button secondary" type="submit">Remove</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="muted">Your cart is empty.</p>
            @endforelse
        </div>

        <div class="card">
            <h3 style="margin-top:0;">Cart summary</h3>
            <div class="row"><span>Subtotal</span><strong>${{ number_format($cartSummary["subtotal"], 2) }}</strong></div>
            <div class="row" style="margin-top:10px;"><span>Total</span><strong>${{ number_format($cartSummary["grand_total"], 2) }}</strong></div>

            <div class="row" style="margin-top:18px;">
                <form method="post" action="{{ route("customer-portal.cart.clear") }}">
                    @csrf
                    <button class="button secondary" type="submit">Clear Cart</button>
                </form>
                <form method="post" action="{{ route("customer-portal.checkout") }}">
                    @csrf
                    <button class="button" type="submit" @disabled($orderLocked)>Checkout</button>
                </form>
            </div>

            @if ($orderLocked)
                <p class="muted" style="margin-top:14px;">Today’s order is locked because the cut-off time has passed.</p>
            @endif
        </div>
    </div>
@endsection

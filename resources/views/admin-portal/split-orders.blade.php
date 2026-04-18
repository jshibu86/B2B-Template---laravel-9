@extends("admin-portal.layouts.master")

@section("title", "Split Orders")
@section("heading", "Split Order Handling")
@section("subheading", "View split order batches, assigned quantities, fulfillment progress, and remaining quantities.")

@section("content")
    @foreach ($orders as $order)
        <div class="card" style="margin-top:18px;">
            <strong>{{ $order->order_number }}</strong>
            <div class="muted">{{ $order->customerProfile->company_name }}</div>
            @foreach ($order->splitBatches as $batch)
                <div class="row" style="padding:10px 0;border-bottom:1px solid rgba(148,163,184,.12); margin-top:10px;">
                    <div>
                        <strong>{{ $batch->batch_name }}</strong>
                        <div class="muted">{{ $batch->notes }}</div>
                    </div>
                    <div class="muted">{{ $batch->fulfilled_quantity }}/{{ $batch->assigned_quantity }} | {{ ucfirst($batch->status) }}</div>
                </div>
            @endforeach
        </div>
    @endforeach
@endsection

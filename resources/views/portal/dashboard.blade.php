@extends("portal.layouts.master")

@section("title", "Dashboard")
@section("heading", "Customer Portal Dashboard")
@section("subheading", "Quick stats, category-restricted ordering, and daily cut-off visibility.")

@section("content")
    <div class="grid metrics">
        @foreach ($stats as $stat)
            <div class="card">
                <div class="muted">{{ $stat["label"] }}</div>
                <h2>{{ $stat["value"] }}</h2>
            </div>
        @endforeach
    </div>

    <div class="grid two" style="margin-top:18px;">
        <div class="card">
            <h3 style="margin-top:0;">Daily order management</h3>
            <p class="muted">Orders close at {{ $cutoffDisplay }}. Remaining time: {{ gmdate("H:i:s", $cutoffRemaining) }}.</p>
            <p class="muted">After the cut-off, edits are locked automatically and the next order cycle begins.</p>
        </div>
        <div class="card">
            <h3 style="margin-top:0;">Assigned business category</h3>
            <p class="muted">{{ $profile->businessCategory->name }}</p>
            <p class="muted">Only products assigned to this category are visible in the customer catalog.</p>
        </div>
    </div>

    <div class="grid two" style="margin-top:18px;">
        <div class="card">
            <h3 style="margin-top:0;">Recent orders</h3>
            <div class="stack">
                @forelse ($orders->take(5) as $order)
                    <div class="row">
                        <div>
                            <strong>{{ $order->order_number }}</strong>
                            <div class="muted">{{ $order->order_date->format("d M Y") }}</div>
                        </div>
                        <div style="text-align:right;">
                            <div class="tag neutral">{{ ucfirst($order->status) }}</div>
                            <div class="muted">${{ number_format($order->grand_total, 2) }}</div>
                        </div>
                    </div>
                @empty
                    <p class="muted">No orders yet.</p>
                @endforelse
            </div>
        </div>

        <div class="card">
            <h3 style="margin-top:0;">Security activity</h3>
            <div class="stack">
                @forelse ($securityActivities as $activity)
                    <div>
                        <strong>{{ ucwords(str_replace("_", " ", $activity->event_type)) }}</strong>
                        <div class="muted">{{ $activity->description }}</div>
                        <div class="muted">{{ $activity->created_at->format("d M Y h:i A") }}</div>
                    </div>
                @empty
                    <p class="muted">No recent security activity.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection

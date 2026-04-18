@extends("admin-portal.layouts.master")

@section("title", "Cut-off Configuration")
@section("heading", "Cut-off Time Configuration")
@section("subheading", "Manage global cut-off time, disabled ordering days, and per-customer overrides.")

@section("content")
    <div class="grid two">
        <div class="card">
            <h3>Global settings</h3>
            <form method="post" action="{{ route("admin-portal.cutoff.update") }}" class="grid">
                @csrf
                <input type="time" name="global_cutoff_time" value="{{ substr($globalCutoffTime, 0, 5) }}">
                <input type="text" name="disabled_order_dates" value="{{ implode(', ', $disabledOrderDates) }}" placeholder="YYYY-MM-DD, YYYY-MM-DD">
                <button class="button" type="submit">Save Settings</button>
            </form>
        </div>
        <div class="card">
            <h3>Customer overrides</h3>
            @foreach ($customers as $customer)
                <div class="row" style="padding:10px 0;border-bottom:1px solid rgba(148,163,184,.12);">
                    <div>
                        <strong>{{ $customer->company_name }}</strong>
                        <div class="muted">{{ $customer->primary_contact_name }}</div>
                    </div>
                    <div>{{ substr($customer->cutoff_time, 0, 5) }}</div>
                </div>
            @endforeach
        </div>
    </div>
@endsection

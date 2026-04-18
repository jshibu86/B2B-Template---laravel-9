@extends("admin-portal.layouts.master")

@section("title", "Invoices")
@section("heading", "Invoice Management")
@section("subheading", "Review invoices, update payment status, add notes, and prepare for email sending.")

@section("content")
    <div class="card">
        <table data-datatable>
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Status</th>
                    <th>Due Date</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invoices as $invoice)
                    <tr>
                        <td>{{ $invoice->invoice_number }}</td>
                        <td>{{ $invoice->order->order_number }}</td>
                        <td>{{ $invoice->order->customerProfile->company_name }}</td>
                        <td>{{ ucfirst($invoice->status) }}</td>
                        <td>{{ optional($invoice->due_at)->format("d M Y") }}</td>
                        <td>${{ number_format($invoice->grand_total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @foreach ($invoices as $invoice)
        <div class="card" style="margin-top:18px;">
            <strong>{{ $invoice->invoice_number }}</strong>
            <div class="muted">{{ $invoice->order->customerProfile->company_name }} | {{ $invoice->order->order_number }}</div>
            <form method="post" action="{{ route("admin-portal.invoices.update", $invoice) }}" class="grid two" style="margin-top:16px;">
                @csrf
                <select name="status">
                    @foreach (["issued","paid","overdue","cancelled"] as $status)
                        <option value="{{ $status }}" @selected($invoice->status === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <input type="text" name="notes" value="{{ $invoice->notes }}" placeholder="Invoice notes">
                <button class="button" type="submit">Update Invoice</button>
            </form>
        </div>
    @endforeach
@endsection

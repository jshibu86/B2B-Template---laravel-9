@extends("portal.layouts.master")

@section("title", "Invoices")
@section("heading", "Invoice Management")
@section("subheading", "View invoice history, download PDFs, and track invoice status.")

@section("content")
    <div class="card">
        <table data-datatable>
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th>Due Date</th>
                    <th>Amount</th>
                    <th>Download</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($invoices as $invoice)
                    <tr>
                        <td>{{ $invoice->invoice_number }}</td>
                        <td>{{ $invoice->order->order_number }}</td>
                        <td>{{ ucfirst($invoice->status) }}</td>
                        <td>{{ optional($invoice->due_at)->format("d M Y") }}</td>
                        <td>${{ number_format($invoice->grand_total, 2) }}</td>
                        <td><a class="button secondary" href="{{ route("customer-portal.invoices.download", $invoice->order->order_number) }}">Download</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="muted">No invoices available.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

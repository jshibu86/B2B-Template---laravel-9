@extends("admin-portal.layouts.master")

@section("title", "Customers")
@section("heading", "Customer Management")
@section("subheading", "Create customer users, assign business categories, and view account activity.")

@section("content")
    <div class="card">
        <div class="row" style="margin-bottom:16px;">
            <h3 style="margin:0;">Customer list</h3>
            <a class="button" href="{{ route("admin-portal.customers.create") }}">Add New Customer</a>
        </div>
            <table data-datatable>
                <thead>
                    <tr>
                        <th>Company</th>
                        <th>Contact</th>
                        <th>Email</th>
                        <th>Category</th>
                        <th>Orders</th>
                        <th>Onboarded</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($customers as $customer)
                        <tr>
                            <td>{{ $customer->company_name }}</td>
                            <td>{{ $customer->primary_contact_name }}</td>
                            <td>{{ $customer->user->email }}</td>
                            <td>{{ $customer->businessCategory->name }}</td>
                            <td>{{ $customer->orders->count() }}</td>
                            <td>{{ optional($customer->onboarded_at)->format("d M Y") }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
    </div>
@endsection

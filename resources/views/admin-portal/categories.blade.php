@extends("admin-portal.layouts.master")

@section("title", "Business Categories")
@section("heading", "Business Categories & Products")
@section("subheading", "Create and manage business categories that control product visibility for customers.")

@section("content")
    <div class="card">
        <div class="row" style="margin-bottom:16px;">
            <h3 style="margin:0;">Existing categories</h3>
            <a class="button" href="{{ route("admin-portal.categories.create") }}">Add New Category</a>
        </div>
            <table data-datatable>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Products</th>
                        <th>Customers</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->slug }}</td>
                            <td>{{ $category->products_count }}</td>
                            <td>{{ $category->customers_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
    </div>
@endsection

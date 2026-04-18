@extends("admin-portal.layouts.master")

@section("title", "Products")
@section("heading", "Products Management")
@section("subheading", "Add products, assign categories, control stock and availability, and prepare for bulk import.")

@section("content")
    <div class="card">
        <div class="row" style="margin-bottom:16px;">
            <h3 style="margin:0;">Product list</h3>
            <a class="button" href="{{ route("admin-portal.products.create") }}">Add New Product</a>
        </div>
            <table data-datatable>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>SKU</th>
                        <th>Type</th>
                        <th>Unit</th>
                        <th>Stock</th>
                        <th>Categories</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td>
                                @if ($product->image_url)
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="width:72px;height:52px;object-fit:cover;border-radius:8px;">
                                @endif
                            </td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->sku }}</td>
                            <td>{{ $product->product_type }}</td>
                            <td>{{ $product->unit }}</td>
                            <td>{{ $product->stock_quantity }}</td>
                            <td>{{ $product->businessCategories->pluck("name")->join(", ") }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
    </div>
@endsection

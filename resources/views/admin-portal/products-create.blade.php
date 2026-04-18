@extends("admin-portal.layouts.master")

@section("title", "Create Product")
@section("heading", "Create Product")
@section("subheading", "Add a new product with category assignment, stock, pricing, and image upload.")

@section("content")
    <div class="card">
        <div class="row" style="margin-bottom:16px;">
            <h3 style="margin:0;">New product</h3>
            <a class="button secondary" href="{{ route("admin-portal.products") }}">Back to List</a>
        </div>
        <form method="post" action="{{ route("admin-portal.products.store") }}" class="grid" enctype="multipart/form-data">
            @csrf
            <input type="text" name="name" placeholder="Product name">
            <input type="text" name="sku" placeholder="SKU">
            <input type="text" name="product_type" placeholder="Product type">
            <input type="text" name="unit" placeholder="Unit">
            <input type="number" step="0.01" name="default_price" placeholder="Default price">
            <input type="number" name="stock_quantity" placeholder="Stock quantity">
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
            <textarea name="description" placeholder="Description"></textarea>
            <select name="business_category_ids[]" multiple>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            <button class="button" type="submit">Create Product</button>
        </form>
    </div>
@endsection

@extends("admin-portal.layouts.master")

@section("title", "Create Category")
@section("heading", "Create Business Category")
@section("subheading", "Add a new category for customer assignment and product visibility.")

@section("content")
    <div class="card">
        <div class="row" style="margin-bottom:16px;">
            <h3 style="margin:0;">New category</h3>
            <a class="button secondary" href="{{ route("admin-portal.categories") }}">Back to List</a>
        </div>
        <form method="post" action="{{ route("admin-portal.categories.store") }}" class="grid">
            @csrf
            <input type="text" name="name" placeholder="Category name">
            <textarea name="description" placeholder="Description"></textarea>
            <button class="button" type="submit">Create Category</button>
        </form>
    </div>
@endsection

@extends("admin-portal.layouts.master")

@section("title", "Create Customer")
@section("heading", "Create Customer")
@section("subheading", "Add a customer account and assign the correct business category and cut-off time.")

@section("content")
    <div class="card">
        <div class="row" style="margin-bottom:16px;">
            <h3 style="margin:0;">New customer</h3>
            <a class="button secondary" href="{{ route("admin-portal.customers") }}">Back to List</a>
        </div>
        <form method="post" action="{{ route("admin-portal.customers.store") }}" class="grid">
            @csrf
            <input type="text" name="company_name" placeholder="Company name">
            <input type="text" name="primary_contact_name" placeholder="Primary contact">
            <input type="email" name="email" placeholder="Email">
            <input type="text" name="phone" placeholder="Phone">
            <input type="time" name="cutoff_time" value="14:00">
            <select name="business_category_id">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            <button class="button" type="submit">Create Customer</button>
        </form>
    </div>
@endsection

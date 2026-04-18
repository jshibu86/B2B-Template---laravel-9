@extends("portal.layouts.master")

@section("title", "Account")
@section("heading", "Account & Security")
@section("subheading", "Profile details, customer category assignment, and recent security activity.")

@section("content")
    <div class="grid two">
        <div class="card">
            <h3 style="margin-top:0;">Account profile</h3>
            <p><strong>Company:</strong> {{ $profile->company_name }}</p>
            <p><strong>Primary contact:</strong> {{ $profile->primary_contact_name }}</p>
            <p><strong>Email:</strong> {{ $profile->user->email }}</p>
            <p><strong>Category:</strong> {{ $profile->businessCategory->name }}</p>
            <p><strong>Cut-off:</strong> {{ $cutoffDisplay }}</p>
        </div>

        <div class="card">
            <h3 style="margin-top:0;">Security activity</h3>
            @forelse ($securityActivities as $activity)
                <div style="padding:10px 0;border-bottom:1px solid #e2e8f0;">
                    <strong>{{ ucwords(str_replace("_", " ", $activity->event_type)) }}</strong>
                    <div class="muted">{{ $activity->description }}</div>
                    <div class="muted">{{ $activity->created_at->format("d M Y h:i A") }}</div>
                </div>
            @empty
                <p class="muted">No activity found.</p>
            @endforelse
        </div>
    </div>

    <div class="card" style="margin-top:18px;">
        <h3 style="margin-top:0;">Password reset</h3>
        <p class="muted">Use the forgot password flow if you need to reset access credentials securely.</p>
        <a class="button secondary" href="{{ route("password.request") }}">Forgot Password</a>
    </div>
@endsection

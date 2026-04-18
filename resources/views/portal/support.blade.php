@extends("portal.layouts.master")

@section("title", "Support")
@section("heading", "Support Center")
@section("subheading", "Submit help requests with clear validation and activity tracking.")

@section("content")
    <div class="grid two">
        <div class="card">
            <h3 style="margin-top:0;">Submit support ticket</h3>
            <form method="post" action="{{ route("customer-portal.async.tickets") }}" class="stack">
                @csrf
                <input type="text" name="subject" placeholder="Subject">
                <textarea name="message" rows="6" placeholder="Describe the issue or request"></textarea>
                <button class="button" type="submit">Send Request</button>
            </form>
        </div>
        <div class="card">
            <h3 style="margin-top:0;">Support notes</h3>
            <p class="muted">Tickets are logged to activity history and can be tied into email notifications, SLAs, or admin workflows.</p>
            <p class="muted">You can extend this next with ticket tables, comments, and staff assignment.</p>
        </div>
    </div>
@endsection

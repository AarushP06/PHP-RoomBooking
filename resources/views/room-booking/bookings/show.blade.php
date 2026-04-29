@extends('layouts.room-booking')

@section('title', 'Booking Details')
@section('heading', 'Booking Detail')
@section('subheading', 'Review a single request, including requester details, schedule, and status transitions permitted by the workflow.')

@section('content')
    <section class="split">
        <article class="panel">
            <div class="kicker">Request</div>
            <h2>{{ $booking->purpose }}</h2>
            <span class="badge status-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span>
            <div class="meta">
                <div>
                    <strong>Room</strong>
                    {{ $booking->room->name }}
                </div>
                <div>
                    <strong>Date</strong>
                    {{ $booking->booking_date->format('M d, Y') }}
                </div>
                <div>
                    <strong>Time</strong>
                    {{ \Illuminate\Support\Str::of($booking->start_time)->substr(0, 5) }} to {{ \Illuminate\Support\Str::of($booking->end_time)->substr(0, 5) }}
                </div>
                <div>
                    <strong>Attendees</strong>
                    {{ $booking->attendees }}
                </div>
                <div>
                    <strong>Requester</strong>
                    {{ $booking->requester_name }}
                </div>
                <div>
                    <strong>Email</strong>
                    {{ $booking->requester_email }}
                </div>
            </div>
            <div class="meta">
                <div>
                    <strong>Phone</strong>
                    {{ $booking->requester_phone ?: 'Not provided' }}
                </div>
                <div>
                    <strong>Created</strong>
                    {{ $booking->created_at->format('M d, Y H:i') }}
                </div>
                <div>
                    <strong>Approved at</strong>
                    {{ optional($booking->approved_at)->format('M d, Y H:i') ?: 'Not approved' }}
                </div>
                <div>
                    <strong>Completed at</strong>
                    {{ optional($booking->completed_at)->format('M d, Y H:i') ?: 'Not completed' }}
                </div>
            </div>
            <div class="panel" style="margin-top: 16px;">
                <strong>Notes</strong>
                <p class="muted">{{ $booking->notes ?: 'No notes provided.' }}</p>
                @if ($booking->rejection_reason)
                    <strong>Rejection reason</strong>
                    <p class="muted">{{ $booking->rejection_reason }}</p>
                @endif
            </div>
        </article>

        <article class="panel">
            <div class="kicker">Workflow</div>
            <h2>Change status</h2>
            @if ($availableTransitions)
                <form method="POST" action="{{ route('room-booking.bookings.status', $booking) }}" class="stack">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label for="status">Next status</label>
                        <select id="status" name="status" required>
                            @foreach ($availableTransitions as $status)
                                <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="rejection_reason">Rejection reason</label>
                        <textarea id="rejection_reason" name="rejection_reason" placeholder="Required only when rejecting a request.">{{ old('rejection_reason') }}</textarea>
                    </div>
                    <div class="actions">
                        <button class="btn" type="submit">Update status</button>
                        <a class="btn secondary" href="{{ route('room-booking.bookings.index') }}">Back to list</a>
                    </div>
                </form>
            @else
                <p class="muted">This booking is in a terminal state and can no longer transition.</p>
                <div class="actions">
                    <a class="btn secondary" href="{{ route('room-booking.bookings.index') }}">Back to list</a>
                </div>
            @endif
        </article>
    </section>
@endsection

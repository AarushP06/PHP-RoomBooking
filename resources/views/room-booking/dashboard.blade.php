@extends('layouts.room-booking')

@section('title', 'Room Booking Dashboard')
@section('heading', 'Room Booking Hub')
@section('subheading', 'Operational view of rooms, pending approvals, and upcoming requests within the /room-booking subsystem.')

@section('content')
    <section class="grid">
        <article class="card">
            <div class="kicker">Rooms</div>
            <div class="metric">{{ $roomCount }}</div>
            <div class="muted">{{ $activeRoomCount }} active and available for requests</div>
        </article>
        <article class="card">
            <div class="kicker">Pending</div>
            <div class="metric">{{ $pendingBookingCount }}</div>
            <div class="muted">Awaiting review or approval</div>
        </article>
        <article class="card">
            <div class="kicker">Today</div>
            <div class="metric">{{ $todayBookingCount }}</div>
            <div class="muted">Bookings scheduled for today</div>
        </article>
    </section>

    <section class="panel">
        <div class="actions">
            <a class="btn" href="{{ route('room-booking.bookings.create') }}">Create booking request</a>
            <a class="btn secondary" href="{{ route('room-booking.rooms.index') }}">Browse rooms</a>
            <a class="btn secondary" href="{{ route('room-booking.bookings.index') }}">Review bookings</a>
        </div>
    </section>

    <section class="panel">
        <div class="kicker">Workflow</div>
        <h2>Business rules at a glance</h2>
        <div class="split">
            <div>
                <p class="muted">Requests start as <strong>pending</strong>, then move to approved, rejected, or cancelled. Approved bookings can later be completed or cancelled.</p>
            </div>
            <div>
                <p class="muted">Validation enforces weekday-only bookings, 08:00-18:00 operating hours, a 4-hour maximum duration, room capacity, and no overlapping active bookings.</p>
            </div>
        </div>
    </section>

    <section class="panel">
        <div class="kicker">Upcoming</div>
        <h2>Next bookings</h2>
        <table>
            <thead>
                <tr>
                    <th>Room</th>
                    <th>Requester</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($upcomingBookings as $booking)
                    <tr>
                        <td>{{ $booking->room->name }}</td>
                        <td>{{ $booking->requester_name }}</td>
                        <td>{{ $booking->booking_date->format('M d, Y') }}</td>
                        <td>{{ \Illuminate\Support\Str::of($booking->start_time)->substr(0, 5) }} to {{ \Illuminate\Support\Str::of($booking->end_time)->substr(0, 5) }}</td>
                        <td><span class="badge status-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span></td>
                        <td><a href="{{ route('room-booking.bookings.show', $booking) }}">Open</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="muted">No upcoming bookings found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection

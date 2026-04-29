@extends('layouts.room_booking')

@section('title', 'Room Booking Dashboard')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">Room Booking Dashboard</h1>
            <p class="text-muted mb-0">Manage bookings, rooms, and requesters from one place.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('room-booking.bookings.create') }}" class="btn btn-primary">New Booking</a>
            <a href="{{ route('room-booking.rooms.create') }}" class="btn btn-outline-primary">Add Room</a>
            <a href="{{ route('room-booking.requesters.create') }}" class="btn btn-outline-secondary">Add Requester</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-muted">Bookings</h2>
                    <p class="display-6 mb-0">{{ $bookings->total() }}</p>
                    <p class="text-muted mb-0">Visible records in the current system.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-muted">Rooms</h2>
                    <p class="display-6 mb-0">{{ $rooms->count() }}</p>
                    <p class="text-muted mb-0">Active rooms available for booking.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-muted">Requesters</h2>
                    <p class="display-6 mb-0">{{ $requesters->count() }}</p>
                    <p class="text-muted mb-0">Requesters currently registered.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h2 class="h5 mb-0">Recent Bookings</h2>
        </div>
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Room</th>
                        <th>Requester</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td>{{ $booking->room->name }}</td>
                            <td>{{ $booking->requester->name }}</td>
                            <td>{{ $booking->booking_date->format('Y-m-d') }}</td>
                            <td>{{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }}</td>
                            <td>{{ $booking->duration_minutes }} min</td>
                            <td><span class="badge text-bg-secondary">{{ ucfirst($booking->status) }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('room-booking.bookings.show', $booking) }}" class="btn btn-sm btn-outline-primary">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No bookings available.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

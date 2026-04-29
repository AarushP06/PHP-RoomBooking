@extends('layouts.room_booking')

@section('title', 'Bookings')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Bookings</h1>
            <p class="text-muted mb-0">Filter bookings and manage booking workflow.</p>
        </div>
        <a href="{{ route('room-booking.bookings.create') }}" class="btn btn-primary">Create Booking</a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('room-booking.bookings.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label for="q" class="form-label">Purpose Keyword</label>
                    <input
                        id="q"
                        type="text"
                        name="q"
                        class="form-control"
                        value="{{ $filters['q'] ?? '' }}"
                        placeholder="Search purpose"
                    >
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Any</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="room_id" class="form-label">Room</label>
                    <select id="room_id" name="room_id" class="form-select">
                        <option value="">Any</option>
                        @foreach ($rooms as $room)
                            <option value="{{ $room->id }}" @selected((string) ($filters['room_id'] ?? '') === (string) $room->id)>{{ $room->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="requester_id" class="form-label">Requester</label>
                    <select id="requester_id" name="requester_id" class="form-select">
                        <option value="">Any</option>
                        @foreach ($requesters as $requester)
                            <option value="{{ $requester->id }}" @selected((string) ($filters['requester_id'] ?? '') === (string) $requester->id)>{{ $requester->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="booking_date" class="form-label">Booking Date</label>
                    <input id="booking_date" type="date" name="booking_date" class="form-control" value="{{ $filters['booking_date'] ?? '' }}">
                </div>
                <div class="col-12">
                    <button class="btn btn-primary" type="submit">Apply Filters</button>
                    <a class="btn btn-outline-secondary" href="{{ route('room-booking.bookings.index') }}">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Room</th>
                        <th>Requester</th>
                        <th>Date</th>
                        <th>Start Time</th>
                        <th>End Time</th>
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
                            <td>{{ substr($booking->start_time, 0, 5) }}</td>
                            <td>{{ substr($booking->end_time, 0, 5) }}</td>
                            <td>{{ $booking->duration_minutes }} min</td>
                            <td><span class="badge text-bg-secondary">{{ ucfirst($booking->status) }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('room-booking.bookings.show', $booking) }}" class="btn btn-sm btn-outline-primary">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">No bookings found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-body">
            {{ $bookings->appends(request()->query())->links() }}
        </div>
    </div>
@endsection

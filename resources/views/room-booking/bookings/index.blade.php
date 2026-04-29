@extends('layouts.room-booking')

@section('title', 'Bookings')
@section('heading', 'Booking Requests')
@section('subheading', 'Track the request pipeline, search by requester or room, and filter by room, date, or workflow status.')

@section('content')
    <section class="panel">
        <form method="GET" class="stack">
            <div class="toolbar">
                <div>
                    <label for="q">Search</label>
                    <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Requester, purpose, or room">
                </div>
                <div>
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="">Any</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="room_id">Room</label>
                    <select id="room_id" name="room_id">
                        <option value="">Any</option>
                        @foreach ($rooms as $room)
                            <option value="{{ $room->id }}" @selected((string) ($filters['room_id'] ?? '') === (string) $room->id)>{{ $room->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="date_from">From</label>
                    <input id="date_from" type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}">
                </div>
                <div>
                    <label for="date_to">To</label>
                    <input id="date_to" type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}">
                </div>
            </div>
            <div class="actions">
                <button class="btn" type="submit">Apply filters</button>
                <a class="btn secondary" href="{{ route('room-booking.bookings.index') }}">Reset</a>
            </div>
        </form>
    </section>

    <section class="panel">
        <table>
            <thead>
                <tr>
                    <th>Room</th>
                    <th>Requester</th>
                    <th>Schedule</th>
                    <th>Purpose</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td>{{ $booking->room->name }}</td>
                        <td>
                            <strong>{{ $booking->requester_name }}</strong>
                            <div class="muted">{{ $booking->requester_email }}</div>
                        </td>
                        <td>
                            {{ $booking->booking_date->format('M d, Y') }}
                            <div class="muted">{{ \Illuminate\Support\Str::of($booking->start_time)->substr(0, 5) }} to {{ \Illuminate\Support\Str::of($booking->end_time)->substr(0, 5) }}</div>
                        </td>
                        <td>{{ $booking->purpose }}</td>
                        <td><span class="badge status-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span></td>
                        <td><a href="{{ route('room-booking.bookings.show', $booking) }}">Open</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="muted">No bookings match the current filters.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $bookings->links() }}</div>
    </section>
@endsection

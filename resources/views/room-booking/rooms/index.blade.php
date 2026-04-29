@extends('layouts.room-booking')

@section('title', 'Rooms')
@section('heading', 'Room Directory')
@section('subheading', 'Search rooms by name, location, capacity, and availability before submitting a booking request.')

@section('content')
    <section class="panel">
        <form method="GET" class="stack">
            <div class="toolbar">
                <div>
                    <label for="q">Search</label>
                    <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Room name or location">
                </div>
                <div>
                    <label for="min_capacity">Minimum capacity</label>
                    <input id="min_capacity" type="number" name="min_capacity" min="1" value="{{ $filters['min_capacity'] ?? '' }}">
                </div>
                <div>
                    <label for="active">Status</label>
                    <select id="active" name="active">
                        <option value="">Any</option>
                        <option value="1" @selected(($filters['active'] ?? '') === '1')>Active</option>
                        <option value="0" @selected(($filters['active'] ?? '') === '0')>Inactive</option>
                    </select>
                </div>
            </div>
            <div class="actions">
                <button class="btn" type="submit">Apply filters</button>
                <a class="btn secondary" href="{{ route('room-booking.rooms.index') }}">Reset</a>
            </div>
        </form>
    </section>

    <section class="panel">
        <table>
            <thead>
                <tr>
                    <th>Room</th>
                    <th>Location</th>
                    <th>Capacity</th>
                    <th>Features</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rooms as $room)
                    <tr>
                        <td>
                            <strong>{{ $room->name }}</strong>
                            <div class="muted">{{ $room->description }}</div>
                        </td>
                        <td>{{ $room->location }}@if($room->floor), Floor {{ $room->floor }}@endif</td>
                        <td>{{ $room->capacity }}</td>
                        <td>{{ collect($room->features)->join(', ') ?: 'None listed' }}</td>
                        <td>
                            <span class="badge {{ $room->is_active ? 'status-approved' : 'status-rejected' }}">
                                {{ $room->is_active ? 'Active' : 'Inactive' }}
                            </span>
                            <div class="muted">{{ $room->upcoming_bookings_count }} upcoming active bookings</div>
                        </td>
                        <td><a href="{{ route('room-booking.bookings.create', ['room_id' => $room->id]) }}">Book</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="muted">No rooms match the current filters.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $rooms->links() }}</div>
    </section>
@endsection

@extends('layouts.room-booking')

@section('title', 'Create Booking')
@section('heading', 'New Booking Request')
@section('subheading', 'Submit a room request for review. Requests start in pending status and must satisfy timing, capacity, and conflict rules.')

@section('content')
    <section class="panel">
        <form method="POST" action="{{ route('room-booking.bookings.store') }}" class="stack">
            @csrf
            <div class="form-grid">
                <div>
                    <label for="room_id">Room</label>
                    <select id="room_id" name="room_id" required>
                        <option value="">Select a room</option>
                        @foreach ($rooms as $room)
                            <option value="{{ $room->id }}" @selected(old('room_id', $selectedRoomId) == $room->id)>
                                {{ $room->name }} ({{ $room->capacity }} seats)
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="requester_name">Requester name</label>
                    <input id="requester_name" name="requester_name" value="{{ old('requester_name') }}" required>
                </div>
                <div>
                    <label for="requester_email">Requester email</label>
                    <input id="requester_email" type="email" name="requester_email" value="{{ old('requester_email') }}" required>
                </div>
                <div>
                    <label for="requester_phone">Requester phone</label>
                    <input id="requester_phone" name="requester_phone" value="{{ old('requester_phone') }}">
                </div>
                <div>
                    <label for="purpose">Purpose</label>
                    <input id="purpose" name="purpose" value="{{ old('purpose') }}" required>
                </div>
                <div>
                    <label for="attendees">Attendees</label>
                    <input id="attendees" type="number" name="attendees" min="1" max="500" value="{{ old('attendees') }}" required>
                </div>
                <div>
                    <label for="booking_date">Booking date</label>
                    <input id="booking_date" type="date" name="booking_date" value="{{ old('booking_date') }}" required>
                </div>
                <div>
                    <label for="start_time">Start time</label>
                    <input id="start_time" type="time" name="start_time" value="{{ old('start_time') }}" required>
                </div>
                <div>
                    <label for="end_time">End time</label>
                    <input id="end_time" type="time" name="end_time" value="{{ old('end_time') }}" required>
                </div>
            </div>
            <div>
                <label for="notes">Notes</label>
                <textarea id="notes" name="notes" placeholder="AV requirements, seating, or access notes">{{ old('notes') }}</textarea>
            </div>
            <div class="actions">
                <button class="btn" type="submit">Submit request</button>
                <a class="btn secondary" href="{{ route('room-booking.bookings.index') }}">Back to bookings</a>
            </div>
        </form>
    </section>
@endsection

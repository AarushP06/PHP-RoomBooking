@extends('layouts.room_booking')

@section('title', 'Create Booking')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h1 class="h4 mb-0">Create Booking</h1>
                </div>
                <div class="card-body">
                    <p class="text-muted">Bookings must stay within 08:00 to 18:00, last no more than 3 hours, and avoid overlaps for the same room.</p>
                    <form method="POST" action="{{ route('room-booking.bookings.store') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="room_id" class="form-label">Room</label>
                                <select id="room_id" name="room_id" class="form-select @error('room_id') is-invalid @enderror" required>
                                    <option value="">Select room</option>
                                    @foreach ($rooms as $room)
                                        <option value="{{ $room->id }}" @selected(old('room_id') == $room->id)>{{ $room->name }} ({{ $room->roomType->name }})</option>
                                    @endforeach
                                </select>
                                @error('room_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="requester_id" class="form-label">Requester</label>
                                <select id="requester_id" name="requester_id" class="form-select @error('requester_id') is-invalid @enderror" required>
                                    <option value="">Select requester</option>
                                    @foreach ($requesters as $requester)
                                        <option value="{{ $requester->id }}" @selected(old('requester_id') == $requester->id)>{{ $requester->name }} ({{ $requester->department }})</option>
                                    @endforeach
                                </select>
                                @error('requester_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label for="booking_date" class="form-label">Booking Date</label>
                                <input id="booking_date" type="date" name="booking_date" class="form-control @error('booking_date') is-invalid @enderror" value="{{ old('booking_date') }}" required>
                                @error('booking_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label for="start_time" class="form-label">Start Time</label>
                                <input id="start_time" type="time" name="start_time" class="form-control @error('start_time') is-invalid @enderror" value="{{ old('start_time') }}" required>
                                @error('start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label for="end_time" class="form-label">End Time</label>
                                <input id="end_time" type="time" name="end_time" class="form-control @error('end_time') is-invalid @enderror" value="{{ old('end_time') }}" required>
                                @error('end_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label for="purpose" class="form-label">Purpose</label>
                                <textarea id="purpose" name="purpose" rows="3" class="form-control @error('purpose') is-invalid @enderror" required>{{ old('purpose') }}</textarea>
                                @error('purpose')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="mt-4 d-flex gap-2">
                            <button class="btn btn-primary" type="submit">Save Booking</button>
                            <a class="btn btn-outline-secondary" href="{{ route('room-booking.bookings.index') }}">Back</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

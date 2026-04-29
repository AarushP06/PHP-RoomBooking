@extends('layouts.room_booking')

@section('title', 'Edit Room')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h1 class="h4 mb-0">Edit Room</h1>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('room-booking.rooms.update', $room) }}">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="room_type_id" class="form-label">Room Type</label>
                                <select id="room_type_id" name="room_type_id" class="form-select @error('room_type_id') is-invalid @enderror" required>
                                    @foreach ($roomTypes as $roomType)
                                        <option value="{{ $roomType->id }}" @selected(old('room_type_id', $room->room_type_id) == $roomType->id)>{{ $roomType->name }}</option>
                                    @endforeach
                                </select>
                                @error('room_type_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="name" class="form-label">Name</label>
                                <input id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $room->name) }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="location" class="form-label">Location</label>
                                <input id="location" name="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location', $room->location) }}" required>
                                @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label for="capacity" class="form-label">Capacity</label>
                                <input id="capacity" type="number" name="capacity" class="form-control @error('capacity') is-invalid @enderror" value="{{ old('capacity', $room->capacity) }}" required>
                                @error('capacity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label for="is_active" class="form-label">Status</label>
                                <select id="is_active" name="is_active" class="form-select">
                                    <option value="1" @selected(old('is_active', (string) (int) $room->is_active) == '1')>Active</option>
                                    <option value="0" @selected(old('is_active', (string) (int) $room->is_active) == '0')>Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="mt-4 d-flex gap-2">
                            <button class="btn btn-primary" type="submit">Update Room</button>
                            <a href="{{ route('room-booking.rooms.index') }}" class="btn btn-outline-secondary">Back</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

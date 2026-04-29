@extends('layouts.room_booking')

@section('title', 'Booking Details')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Booking Details</h1>
            <p class="text-muted mb-0">Review booking information and workflow history.</p>
        </div>
        <a href="{{ route('room-booking.bookings.index') }}" class="btn btn-outline-secondary">Back to Bookings</a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4"><strong>Room:</strong><br>{{ $booking->room->name }}</div>
                <div class="col-md-4"><strong>Requester:</strong><br>{{ $booking->requester->name }}</div>
                <div class="col-md-4"><strong>Status:</strong><br><span class="badge text-bg-secondary">{{ ucfirst($booking->status) }}</span></div>
                <div class="col-md-4"><strong>Date:</strong><br>{{ $booking->booking_date->format('Y-m-d') }}</div>
                <div class="col-md-4"><strong>Start Time:</strong><br>{{ substr($booking->start_time, 0, 5) }}</div>
                <div class="col-md-4"><strong>End Time:</strong><br>{{ substr($booking->end_time, 0, 5) }}</div>
                <div class="col-md-4"><strong>Duration:</strong><br>{{ $booking->duration_minutes }} minutes</div>
                <div class="col-md-4"><strong>Room Type:</strong><br>{{ $booking->room->roomType->name }}</div>
                <div class="col-md-4"><strong>Department:</strong><br>{{ $booking->requester->department }}</div>
                <div class="col-12"><strong>Purpose:</strong><br>{{ $booking->purpose }}</div>
            </div>
        </div>
    </div>

    @if ($booking->status === \App\Models\Booking::STATUS_BOOKED)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white">
                <h2 class="h5 mb-0">Actions</h2>
            </div>
            <div class="card-body d-flex flex-wrap gap-2">
                <form method="POST" action="{{ route('room-booking.bookings.complete', $booking) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="note" value="Booking marked as completed.">
                    <button class="btn btn-success" type="submit">Complete</button>
                </form>

                <form method="POST" action="{{ route('room-booking.bookings.cancel', $booking) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="note" value="Booking cancelled.">
                    <button class="btn btn-warning text-white" type="submit">Cancel</button>
                </form>
            </div>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h2 class="h5 mb-0">Booking History</h2>
        </div>
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Action</th>
                        <th>Old Status</th>
                        <th>New Status</th>
                        <th>Note</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($booking->histories->sortByDesc('created_at') as $history)
                        <tr>
                            <td>{{ ucfirst($history->action) }}</td>
                            <td>{{ $history->old_status ?: '-' }}</td>
                            <td>{{ $history->new_status ?: '-' }}</td>
                            <td>{{ $history->note ?: '-' }}</td>
                            <td>{{ $history->created_at->format('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No history records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

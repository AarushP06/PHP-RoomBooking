@extends('layouts.room_booking')

@section('title', 'Requesters')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Requesters</h1>
            <p class="text-muted mb-0">Manage employees or teams requesting room bookings.</p>
        </div>
        <a href="{{ route('room-booking.requesters.create') }}" class="btn btn-primary">Create Requester</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th>Bookings</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($requesters as $requester)
                        <tr>
                            <td>{{ $requester->name }}</td>
                            <td>{{ $requester->email }}</td>
                            <td>{{ $requester->department }}</td>
                            <td>{{ $requester->bookings_count }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">No requesters found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-body">
            {{ $requesters->links() }}
        </div>
    </div>
@endsection

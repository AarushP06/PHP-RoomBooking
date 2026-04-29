<?php

namespace App\Http\Controllers\RoomBooking;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Requester;
use App\Models\Room;
use App\Services\RoomBooking\BookingService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RoomBookingController extends Controller
{
    public function __construct(
        private readonly BookingService $bookingService
    ) {
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:'.implode(',', Booking::STATUSES)],
            'room_id' => ['nullable', 'integer', 'exists:rooms,id'],
            'requester_id' => ['nullable', 'integer', 'exists:requesters,id'],
            'booking_date' => ['nullable', 'date'],
        ]);

        $bookings = Booking::query()
            ->with(['room.roomType', 'requester'])
            ->when($filters['q'] ?? null, function ($query, $keyword): void {
                $query->where('purpose', 'like', "%{$keyword}%");
            })
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['room_id'] ?? null, fn ($query, $roomId) => $query->where('room_id', $roomId))
            ->when($filters['requester_id'] ?? null, fn ($query, $requesterId) => $query->where('requester_id', $requesterId))
            ->when($filters['booking_date'] ?? null, fn ($query, $date) => $query->whereDate('booking_date', $date))
            ->orderBy('booking_date')
            ->orderBy('start_time')
            ->paginate(12);

        $view = $request->routeIs('room-booking.index')
            ? 'room_booking.index'
            : 'room_booking.bookings.index';

        return view($view, [
            'bookings' => $bookings,
            'filters' => $filters,
            'rooms' => Room::query()->where('is_active', true)->orderBy('name')->get(),
            'requesters' => Requester::query()->orderBy('name')->get(),
            'statuses' => Booking::STATUSES,
        ]);
    }

    public function create(): View
    {
        return view('room_booking.bookings.create', [
            'rooms' => Room::query()->where('is_active', true)->with('roomType')->orderBy('name')->get(),
            'requesters' => Requester::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'requester_id' => ['required', 'integer', 'exists:requesters,id'],
            'booking_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'purpose' => ['required', 'string', 'min:5', 'max:255'],
        ]);

        $booking = $this->bookingService->create($data);

        return redirect()
            ->route('room-booking.bookings.show', $booking)
            ->with('status', 'Booking created successfully.');
    }

    public function show(Booking $booking): View
    {
        $booking->load(['room.roomType', 'requester', 'histories']);

        return view('room_booking.bookings.show', [
            'booking' => $booking,
        ]);
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        $data = $request->validate([
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->bookingService->cancel($booking, $data['note'] ?? null);

        return redirect()
            ->route('room-booking.bookings.show', $booking)
            ->with('status', 'Booking cancelled successfully.');
    }

    public function complete(Request $request, Booking $booking): RedirectResponse
    {
        $data = $request->validate([
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->bookingService->complete($booking, $data['note'] ?? null);

        return redirect()
            ->route('room-booking.bookings.show', $booking)
            ->with('status', 'Booking marked as completed.');
    }
}

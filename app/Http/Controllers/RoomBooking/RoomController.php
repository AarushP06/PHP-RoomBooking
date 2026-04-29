<?php

namespace App\Http\Controllers\RoomBooking;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'room_type_id' => ['nullable', 'integer', 'exists:room_types,id'],
            'min_capacity' => ['nullable', 'integer', 'min:1', 'max:500'],
            'active' => ['nullable', 'in:0,1'],
        ]);

        $rooms = Room::query()
            ->with('roomType')
            ->withCount('bookings')
            ->when($filters['q'] ?? null, function ($query, $search): void {
                $query->where(function ($query) use ($search): void {
                    $query
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%");
                });
            })
            ->when($filters['room_type_id'] ?? null, fn ($query, $roomTypeId) => $query->where('room_type_id', $roomTypeId))
            ->when($filters['min_capacity'] ?? null, fn ($query, $minCapacity) => $query->where('capacity', '>=', (int) $minCapacity))
            ->when(($filters['active'] ?? '') !== '', fn ($query) => $query->where('is_active', (bool) $filters['active']))
            ->orderByDesc('is_active')
            ->orderBy('capacity')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('room_booking.rooms.index', [
            'rooms' => $rooms,
            'filters' => $filters,
            'roomTypes' => RoomType::query()->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('room_booking.rooms.create', [
            'roomTypes' => RoomType::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Room::query()->create($request->validate([
            'room_type_id' => ['required', 'integer', 'exists:room_types,id'],
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
        ]) + [
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('room-booking.rooms.index')
            ->with('status', 'Room created successfully.');
    }

    public function edit(Room $room): View
    {
        return view('room_booking.rooms.edit', [
            'room' => $room,
            'roomTypes' => RoomType::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $room->update($request->validate([
            'room_type_id' => ['required', 'integer', 'exists:room_types,id'],
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
        ]) + [
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('room-booking.rooms.index')
            ->with('status', 'Room updated successfully.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        $room->delete();

        return redirect()
            ->route('room-booking.rooms.index')
            ->with('status', 'Room deleted successfully.');
    }
}

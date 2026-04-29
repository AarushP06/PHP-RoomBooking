<?php

namespace App\Http\Controllers\RoomBooking;

use App\Http\Controllers\Controller;
use App\Models\Requester;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RequesterController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
        ]);

        $requesters = Requester::query()
            ->when($filters['q'] ?? null, function ($query, $search): void {
                $query->where(function ($query) use ($search): void {
                    $query
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($filters['department'] ?? null, fn ($query, $department) => $query->where('department', $department))
            ->withCount('bookings')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('room_booking.requesters.index', [
            'requesters' => $requesters,
            'filters' => $filters,
            'departments' => Requester::query()->select('department')->distinct()->orderBy('department')->pluck('department'),
        ]);
    }

    public function create(): View
    {
        return view('room_booking.requesters.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $requester = Requester::query()->create($request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:requesters,email'],
            'department' => ['required', 'string', 'max:255'],
        ]));

        return redirect()
            ->route('room-booking.requesters.index')
            ->with('status', "Requester {$requester->name} created successfully.");
    }
}

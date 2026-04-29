<?php

namespace App\Services\RoomBooking;

use App\Models\Booking;
use App\Models\BookingHistory;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingService
{
    private const BUSINESS_OPEN = '08:00';
    private const BUSINESS_CLOSE = '18:00';
    private const MAX_DURATION_MINUTES = 180;
    private const MAX_BOOKINGS_PER_REQUESTER_PER_DAY = 2;

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Booking
    {
        $room = Room::query()->findOrFail($data['room_id']);
        $durationMinutes = $this->validateBookingRules(
            room: $room,
            requesterId: (int) $data['requester_id'],
            bookingDate: (string) $data['booking_date'],
            startTime: (string) $data['start_time'],
            endTime: (string) $data['end_time'],
        );

        return DB::transaction(function () use ($data, $durationMinutes): Booking {
            $booking = Booking::query()->create([
                'room_id' => $data['room_id'],
                'requester_id' => $data['requester_id'],
                'booking_date' => $data['booking_date'],
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'purpose' => $data['purpose'],
                'status' => Booking::STATUS_BOOKED,
                'duration_minutes' => $durationMinutes,
            ]);

            $this->recordHistory(
                booking: $booking,
                action: 'created',
                oldStatus: null,
                newStatus: Booking::STATUS_BOOKED,
                note: 'Booking created.',
            );

            return $booking;
        });
    }

    public function complete(Booking $booking, ?string $note = null): Booking
    {
        return $this->transition($booking, Booking::STATUS_COMPLETED, 'completed', $note);
    }

    public function cancel(Booking $booking, ?string $note = null): Booking
    {
        return $this->transition($booking, Booking::STATUS_CANCELLED, 'cancelled', $note);
    }

    private function transition(Booking $booking, string $newStatus, string $action, ?string $note): Booking
    {
        if ($booking->status !== Booking::STATUS_BOOKED) {
            throw ValidationException::withMessages([
                'status' => 'Only booked bookings can be completed or cancelled.',
            ]);
        }

        return DB::transaction(function () use ($booking, $newStatus, $action, $note): Booking {
            $oldStatus = $booking->status;

            $booking->update([
                'status' => $newStatus,
            ]);

            $this->recordHistory(
                booking: $booking,
                action: $action,
                oldStatus: $oldStatus,
                newStatus: $newStatus,
                note: $note,
            );

            return $booking->refresh();
        });
    }

    private function validateBookingRules(
        Room $room,
        int $requesterId,
        string $bookingDate,
        string $startTime,
        string $endTime
    ): int {
        if (! $room->is_active) {
            throw ValidationException::withMessages([
                'room_id' => 'The selected room is inactive and cannot be booked.',
            ]);
        }

        $start = Carbon::createFromFormat('Y-m-d H:i', "{$bookingDate} {$startTime}");
        $end = Carbon::createFromFormat('Y-m-d H:i', "{$bookingDate} {$endTime}");

        if ($end->lessThanOrEqualTo($start)) {
            throw ValidationException::withMessages([
                'end_time' => 'End time must be after start time.',
            ]);
        }

        if ($start->format('H:i') < self::BUSINESS_OPEN || $end->format('H:i') > self::BUSINESS_CLOSE) {
            throw ValidationException::withMessages([
                'start_time' => 'Bookings must be within business hours of 08:00 to 18:00.',
            ]);
        }

        $durationMinutes = (int) $start->diffInMinutes($end);

        if ($durationMinutes > self::MAX_DURATION_MINUTES) {
            throw ValidationException::withMessages([
                'end_time' => 'A booking cannot be longer than 3 hours.',
            ]);
        }

        $overlapExists = Booking::query()
            ->where('room_id', $room->id)
            ->whereDate('booking_date', $bookingDate)
            ->where('status', '!=', Booking::STATUS_CANCELLED)
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime)
            ->exists();

        if ($overlapExists) {
            throw ValidationException::withMessages([
                'start_time' => 'This room already has a booking that overlaps with the selected time.',
            ]);
        }

        $requesterBookingCount = Booking::query()
            ->where('requester_id', $requesterId)
            ->whereDate('booking_date', $bookingDate)
            ->where('status', '!=', Booking::STATUS_CANCELLED)
            ->count();

        if ($requesterBookingCount >= self::MAX_BOOKINGS_PER_REQUESTER_PER_DAY) {
            throw ValidationException::withMessages([
                'requester_id' => 'This requester already has the maximum of 2 active bookings for that date.',
            ]);
        }

        return $durationMinutes;
    }

    private function recordHistory(
        Booking $booking,
        string $action,
        ?string $oldStatus,
        ?string $newStatus,
        ?string $note
    ): void {
        BookingHistory::query()->create([
            'booking_id' => $booking->id,
            'action' => $action,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'note' => $note,
        ]);
    }
}

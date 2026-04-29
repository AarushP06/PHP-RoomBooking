<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\BookingHistory;
use App\Models\Requester;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomBookingSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $roomTypes = collect([
            [
                'name' => 'Conference Room',
                'description' => 'Rooms designed for formal meetings, presentations, and team reviews.',
            ],
            [
                'name' => 'Training Room',
                'description' => 'Larger spaces suited for workshops, onboarding, and classroom-style sessions.',
            ],
            [
                'name' => 'Huddle Room',
                'description' => 'Small rooms intended for quick collaboration and focused discussion.',
            ],
        ])->map(fn (array $roomType) => RoomType::query()->updateOrCreate(
            ['name' => $roomType['name']],
            $roomType,
        ));

        $rooms = collect([
            [
                'room_type_name' => 'Conference Room',
                'name' => 'Atlas Boardroom',
                'location' => 'North Wing',
                'capacity' => 12,
                'is_active' => true,
            ],
            [
                'room_type_name' => 'Conference Room',
                'name' => 'Cedar Meeting Room',
                'location' => 'South Wing',
                'capacity' => 10,
                'is_active' => true,
            ],
            [
                'room_type_name' => 'Training Room',
                'name' => 'Orchid Training Hall',
                'location' => 'Annex Building',
                'capacity' => 30,
                'is_active' => true,
            ],
            [
                'room_type_name' => 'Huddle Room',
                'name' => 'Harbor Huddle Room',
                'location' => 'East Wing',
                'capacity' => 6,
                'is_active' => true,
            ],
            [
                'room_type_name' => 'Huddle Room',
                'name' => 'Maple Collaboration Pod',
                'location' => 'Main Building',
                'capacity' => 4,
                'is_active' => false,
            ],
        ])->map(function (array $room) use ($roomTypes) {
            $roomType = $roomTypes->firstWhere('name', $room['room_type_name']);

            return Room::query()->updateOrCreate(
                ['name' => $room['name']],
                [
                    'room_type_id' => $roomType->id,
                    'name' => $room['name'],
                    'location' => $room['location'],
                    'capacity' => $room['capacity'],
                    'is_active' => $room['is_active'],
                ]
            );
        });

        $requesters = collect([
            ['name' => 'Aarav Shah', 'email' => 'aarav@example.com', 'department' => 'Operations'],
            ['name' => 'Mia Chen', 'email' => 'mia@example.com', 'department' => 'Human Resources'],
            ['name' => 'Noah Patel', 'email' => 'noah@example.com', 'department' => 'Engineering'],
            ['name' => 'Sophia Gomez', 'email' => 'sophia@example.com', 'department' => 'Finance'],
            ['name' => 'Liam Walker', 'email' => 'liam@example.com', 'department' => 'Marketing'],
        ])->map(fn (array $requester) => Requester::query()->updateOrCreate(
            ['email' => $requester['email']],
            $requester,
        ));

        $bookings = collect([
            [
                'room_name' => 'Atlas Boardroom',
                'requester_email' => 'aarav@example.com',
                'booking_date' => now()->nextWeekday()->toDateString(),
                'start_time' => '09:00',
                'end_time' => '11:00',
                'purpose' => 'Quarterly planning review',
                'status' => Booking::STATUS_BOOKED,
                'duration_minutes' => 120,
            ],
            [
                'room_name' => 'Harbor Huddle Room',
                'requester_email' => 'mia@example.com',
                'booking_date' => now()->nextWeekday()->addDay()->toDateString(),
                'start_time' => '13:00',
                'end_time' => '14:30',
                'purpose' => 'Candidate interview panel',
                'status' => Booking::STATUS_COMPLETED,
                'duration_minutes' => 90,
            ],
            [
                'room_name' => 'Orchid Training Hall',
                'requester_email' => 'noah@example.com',
                'booking_date' => now()->nextWeekday()->addDays(2)->toDateString(),
                'start_time' => '10:00',
                'end_time' => '12:00',
                'purpose' => 'New starter induction',
                'status' => Booking::STATUS_CANCELLED,
                'duration_minutes' => 120,
            ],
        ])->map(function (array $booking) use ($rooms, $requesters) {
            $room = $rooms->firstWhere('name', $booking['room_name']);
            $requester = $requesters->firstWhere('email', $booking['requester_email']);

            return Booking::query()->updateOrCreate(
                [
                    'room_id' => $room->id,
                    'requester_id' => $requester->id,
                    'booking_date' => $booking['booking_date'],
                    'start_time' => $booking['start_time'],
                ],
                [
                    'room_id' => $room->id,
                    'requester_id' => $requester->id,
                    'booking_date' => $booking['booking_date'],
                    'start_time' => $booking['start_time'],
                    'end_time' => $booking['end_time'],
                    'purpose' => $booking['purpose'],
                    'status' => $booking['status'],
                    'duration_minutes' => $booking['duration_minutes'],
                ]
            );
        });

        foreach ($bookings as $booking) {
            BookingHistory::query()->updateOrCreate(
                [
                    'booking_id' => $booking->id,
                    'action' => 'created',
                    'new_status' => Booking::STATUS_BOOKED,
                ],
                [
                    'old_status' => null,
                    'note' => 'Booking was created in the room_booking subsystem.',
                ]
            );

            if ($booking->status !== Booking::STATUS_BOOKED) {
                BookingHistory::query()->updateOrCreate(
                    [
                        'booking_id' => $booking->id,
                        'action' => strtolower($booking->status),
                        'new_status' => $booking->status,
                    ],
                    [
                        'old_status' => Booking::STATUS_BOOKED,
                        'note' => "Booking status changed to {$booking->status}.",
                    ]
                );
            }
        }
    }
}

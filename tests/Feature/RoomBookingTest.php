<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Requester;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoomBookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_room_booking_index_route_is_available(): void
    {
        $response = $this->get('/room-booking');

        $response->assertOk();
        $response->assertSee('Room Booking Dashboard');
    }

    public function test_booking_can_be_created_when_rules_are_satisfied(): void
    {
        [$room, $requester] = $this->makeRoomAndRequester();

        $response = $this->post('/room-booking/bookings', [
            'room_id' => $room->id,
            'requester_id' => $requester->id,
            'booking_date' => now()->addDay()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '11:00',
            'purpose' => 'Sprint planning session',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('bookings', [
            'room_id' => $room->id,
            'requester_id' => $requester->id,
            'status' => Booking::STATUS_BOOKED,
            'duration_minutes' => 120,
        ]);

        $this->assertDatabaseHas('booking_histories', [
            'action' => 'created',
            'new_status' => Booking::STATUS_BOOKED,
        ]);
    }

    public function test_booking_must_stay_within_business_hours(): void
    {
        [$room, $requester] = $this->makeRoomAndRequester();

        $response = $this->from('/room-booking/bookings/create')->post('/room-booking/bookings', [
            'room_id' => $room->id,
            'requester_id' => $requester->id,
            'booking_date' => now()->addDay()->toDateString(),
            'start_time' => '07:30',
            'end_time' => '09:00',
            'purpose' => 'Early room access',
        ]);

        $response->assertRedirect('/room-booking/bookings/create');
        $response->assertSessionHasErrors('start_time');
    }

    public function test_booking_cannot_exceed_three_hours(): void
    {
        [$room, $requester] = $this->makeRoomAndRequester();

        $response = $this->from('/room-booking/bookings/create')->post('/room-booking/bookings', [
            'room_id' => $room->id,
            'requester_id' => $requester->id,
            'booking_date' => now()->addDay()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '12:30',
            'purpose' => 'Extended workshop',
        ]);

        $response->assertRedirect('/room-booking/bookings/create');
        $response->assertSessionHasErrors('end_time');
    }

    public function test_overlapping_booking_is_rejected_but_cancelled_booking_does_not_block(): void
    {
        [$room, $requester] = $this->makeRoomAndRequester();
        $otherRequester = Requester::query()->create([
            'name' => 'Second Requester',
            'email' => 'second@example.com',
            'department' => 'IT',
        ]);

        Booking::query()->create([
            'room_id' => $room->id,
            'requester_id' => $requester->id,
            'booking_date' => now()->addDay()->toDateString(),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'purpose' => 'Existing booking',
            'status' => Booking::STATUS_CANCELLED,
            'duration_minutes' => 60,
        ]);

        $okResponse = $this->post('/room-booking/bookings', [
            'room_id' => $room->id,
            'requester_id' => $otherRequester->id,
            'booking_date' => now()->addDay()->toDateString(),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'purpose' => 'Allowed because previous booking was cancelled',
        ]);

        $okResponse->assertRedirect();

        Booking::query()->create([
            'room_id' => $room->id,
            'requester_id' => $requester->id,
            'booking_date' => now()->addDays(2)->toDateString(),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'purpose' => 'Active booking',
            'status' => Booking::STATUS_BOOKED,
            'duration_minutes' => 60,
        ]);

        $blockedResponse = $this->from('/room-booking/bookings/create')->post('/room-booking/bookings', [
            'room_id' => $room->id,
            'requester_id' => $otherRequester->id,
            'booking_date' => now()->addDays(2)->toDateString(),
            'start_time' => '10:30',
            'end_time' => '11:30',
            'purpose' => 'Should overlap',
        ]);

        $blockedResponse->assertRedirect('/room-booking/bookings/create');
        $blockedResponse->assertSessionHasErrors('start_time');
    }

    public function test_requester_can_only_make_two_bookings_per_day(): void
    {
        [$room, $requester] = $this->makeRoomAndRequester();
        $secondRoom = Room::query()->create([
            'room_type_id' => $room->room_type_id,
            'name' => 'Second Room',
            'location' => 'Level 2',
            'capacity' => 8,
            'is_active' => true,
        ]);
        $thirdRoom = Room::query()->create([
            'room_type_id' => $room->room_type_id,
            'name' => 'Third Room',
            'location' => 'Level 3',
            'capacity' => 8,
            'is_active' => true,
        ]);

        $date = now()->addDay()->toDateString();

        Booking::query()->create([
            'room_id' => $room->id,
            'requester_id' => $requester->id,
            'booking_date' => $date,
            'start_time' => '09:00',
            'end_time' => '10:00',
            'purpose' => 'First booking',
            'status' => Booking::STATUS_BOOKED,
            'duration_minutes' => 60,
        ]);

        Booking::query()->create([
            'room_id' => $secondRoom->id,
            'requester_id' => $requester->id,
            'booking_date' => $date,
            'start_time' => '11:00',
            'end_time' => '12:00',
            'purpose' => 'Second booking',
            'status' => Booking::STATUS_BOOKED,
            'duration_minutes' => 60,
        ]);

        $response = $this->from('/room-booking/bookings/create')->post('/room-booking/bookings', [
            'room_id' => $thirdRoom->id,
            'requester_id' => $requester->id,
            'booking_date' => $date,
            'start_time' => '13:00',
            'end_time' => '14:00',
            'purpose' => 'Third booking blocked',
        ]);

        $response->assertRedirect('/room-booking/bookings/create');
        $response->assertSessionHasErrors('requester_id');
    }

    public function test_booked_booking_can_be_completed_and_terminal_states_cannot_change_again(): void
    {
        [$room, $requester] = $this->makeRoomAndRequester();

        $booking = Booking::query()->create([
            'room_id' => $room->id,
            'requester_id' => $requester->id,
            'booking_date' => now()->addDay()->toDateString(),
            'start_time' => '14:00',
            'end_time' => '15:00',
            'purpose' => 'Daily sync',
            'status' => Booking::STATUS_BOOKED,
            'duration_minutes' => 60,
        ]);

        $completeResponse = $this->patch("/room-booking/bookings/{$booking->id}/complete", [
            'note' => 'Meeting finished successfully.',
        ]);

        $completeResponse->assertRedirect();
        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => Booking::STATUS_COMPLETED,
        ]);
        $this->assertDatabaseHas('booking_histories', [
            'booking_id' => $booking->id,
            'action' => 'completed',
            'old_status' => Booking::STATUS_BOOKED,
            'new_status' => Booking::STATUS_COMPLETED,
        ]);

        $cancelResponse = $this->from("/room-booking/bookings/{$booking->id}")->patch("/room-booking/bookings/{$booking->id}/cancel", [
            'note' => 'Should fail.',
        ]);

        $cancelResponse->assertRedirect("/room-booking/bookings/{$booking->id}");
        $cancelResponse->assertSessionHasErrors('status');
    }

    /**
     * @return array{0: Room, 1: Requester}
     */
    private function makeRoomAndRequester(): array
    {
        $roomType = RoomType::query()->create([
            'name' => 'Conference',
            'description' => 'Conference space',
        ]);

        $room = Room::query()->create([
            'room_type_id' => $roomType->id,
            'name' => 'North Room',
            'location' => 'North Wing',
            'capacity' => 10,
            'is_active' => true,
        ]);

        $requester = Requester::query()->create([
            'name' => 'Jamie Lee',
            'email' => 'jamie@example.com',
            'department' => 'Engineering',
        ]);

        return [$room, $requester];
    }
}

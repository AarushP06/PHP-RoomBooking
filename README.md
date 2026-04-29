# Room Booking Subsystem

## 1. Subsystem Name

Room Booking Subsystem

## 2. Short Description

This subsystem is a Laravel-based room booking module for managing rooms, requesters, bookings, and booking history. It allows users to create bookings, enforce business rules, track status changes, and filter booking records from the `/room-booking` route group.

## 3. Main Features

- Create, edit, and delete rooms
- Create requesters
- Create bookings with automatic duration calculation
- Prevent overlapping room bookings
- Enforce business-hour and maximum-duration rules
- Limit requesters to 2 active bookings per day
- Cancel or complete bookings
- Record booking history automatically
- Filter bookings by room, requester, date, status, and purpose keyword

## 4. Business Rules

- Business hours are `08:00` to `18:00`
- End time must be after start time
- Maximum booking duration is `3 hours`
- `duration_minutes` is calculated automatically
- A room cannot have overlapping bookings on the same date
- Cancelled bookings do not count as overlaps
- One requester can have a maximum of `2` active bookings per day
- Only active rooms can be booked

## 5. Workflow

Initial status:

- `booked`

Allowed transitions:

- `booked -> completed`
- `booked -> cancelled`

Terminal statuses:

- `completed`
- `cancelled`

Completed and cancelled bookings cannot change status again.

## 6. Database Tables

- `room_types`
- `rooms`
- `requesters`
- `bookings`
- `booking_histories`

## 7. Relationships

- `RoomType hasMany Rooms`
- `Room belongsTo RoomType`
- `Room hasMany Bookings`
- `Requester hasMany Bookings`
- `Booking belongsTo Room`
- `Booking belongsTo Requester`
- `Booking hasMany BookingHistories`
- `BookingHistory belongsTo Booking`

## 8. Route List

All routes use this group:

```php
Route::prefix('room-booking')->name('room-booking.')->group(...)
```

Routes:

- `GET /room-booking` -> dashboard / booking overview
- `GET /room-booking/rooms`
- `GET /room-booking/rooms/create`
- `POST /room-booking/rooms`
- `GET /room-booking/rooms/{room}/edit`
- `PUT /room-booking/rooms/{room}`
- `DELETE /room-booking/rooms/{room}`
- `GET /room-booking/requesters`
- `GET /room-booking/requesters/create`
- `POST /room-booking/requesters`
- `GET /room-booking/bookings`
- `GET /room-booking/bookings/create`
- `POST /room-booking/bookings`
- `GET /room-booking/bookings/{booking}`
- `PATCH /room-booking/bookings/{booking}/cancel`
- `PATCH /room-booking/bookings/{booking}/complete`

## 9. Setup Instructions

1. Install dependencies:

```bash
composer install
```

2. Copy environment file if needed:

```bash
copy .env.example .env
```

3. Generate the application key:

```bash
php artisan key:generate
```

4. Configure database settings in `.env`

5. Run fresh migrations with seed data:

```bash
php artisan migrate:fresh --seed
```

6. Start the application:

```bash
php artisan serve
```

7. Open:

```text
http://127.0.0.1:8000
```

Then use the Room Booking links from the home page, or go directly to:

```text
http://127.0.0.1:8000/room-booking
```

## 10. Demo Steps

1. Create a room
   Open `/room-booking/rooms/create`, enter room type, name, location, capacity, and save.

2. Create a requester
   Open `/room-booking/requesters/create`, enter requester name, email, and department, then save.

3. Create a booking
   Open `/room-booking/bookings/create`, choose a room and requester, enter date, start time, end time, and purpose, then save.

4. Test overlapping booking error
   Create a second booking for the same room, same date, and overlapping time. The form should reject it with an overlap error.

5. Test business hours error
   Try creating a booking before `08:00` or ending after `18:00`. The form should reject it.

6. Test max duration error
   Try creating a booking longer than `3 hours`. The form should reject it.

7. Cancel a booking
   Open a booking with status `booked`, click `Cancel`, and confirm the booking status changes to `cancelled`.

8. Complete a booking
   Open a booking with status `booked`, click `Complete`, and confirm the booking status changes to `completed`.

9. Filter bookings
   Open `/room-booking/bookings` and filter by room, requester, booking date, status, or purpose keyword.

10. View booking history
   Open a booking details page and review the `Booking History` section to see creation and status-change records.

## Notes

- The subsystem is reachable from the main home page through quick links.
- Booking pagination keeps active filters by using:

```php
$bookings->appends(request()->query())->links()
```

- Automated verification can be run with:

```bash
php artisan test
```

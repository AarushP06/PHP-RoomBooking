# Room Booking Laravel Subsystem

This repository now includes a self-contained room booking subsystem built into the existing Laravel 12 application.

## Access

- Dashboard: `/room-booking`
- Rooms: `/room-booking/rooms`
- Bookings: `/room-booking/bookings`
- New request: `/room-booking/bookings/create`

## Included scope

- Database migrations for `rooms` and `bookings`
- Eloquent models with query filtering helpers
- Controllers and prefixed web routes
- Blade views for dashboard, room browsing, booking creation, booking listing, and booking detail
- Database seeder with sample rooms and bookings
- Form request validation for booking creation and workflow updates
- Business rule enforcement through a dedicated booking service
- Search and filtering for rooms and bookings
- Booking workflow state transitions

## Booking workflow

Initial status:

- `pending`

Allowed transitions:

- `pending -> approved`
- `pending -> rejected`
- `pending -> cancelled`
- `approved -> completed`
- `approved -> cancelled`

Terminal statuses:

- `rejected`
- `cancelled`
- `completed`

## Business rules

- Only active rooms can be booked.
- Attendee count cannot exceed room capacity.
- Booking date must be today or later.
- Bookings are limited to weekdays.
- Operating hours are `08:00` to `18:00`.
- Maximum duration per booking is 4 hours.
- Overlapping `pending` or `approved` bookings for the same room are blocked.
- A rejection reason is required when moving a request to `rejected`.

## Search and filtering

Rooms:

- Text search by room name, location, floor, or description
- Minimum capacity filter
- Active or inactive filter

Bookings:

- Text search by requester name, requester email, purpose, or room name
- Status filter
- Room filter
- Date range filter

## Setup

1. Install dependencies if needed:

```bash
composer install
```

2. Configure your `.env` database settings.

3. Run the migrations and seeders:

```bash
php artisan migrate --seed
```

4. Start the local server:

```bash
php artisan serve
```

5. Open `http://localhost:8000/room-booking`.

## Seeded demo data

The `RoomBookingSeeder` adds:

- Multiple rooms with capacities, locations, and feature lists
- Example bookings in `pending`, `approved`, and `completed` states

The default `DatabaseSeeder` also keeps the example Laravel user and now calls the room booking seeder.

## Tests

Run the automated test suite with:

```bash
php artisan test
```

Feature coverage includes:

- Room booking dashboard route availability
- Successful booking creation
- Overlap prevention
- Workflow transition updates

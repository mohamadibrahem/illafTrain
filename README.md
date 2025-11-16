# Booking Control Panel

A Laravel 10 + Filament based back-office to manage customer bookings and expose a public booking endpoint. The panel supports two roles (Admin and Staff), enforces authorization through Laravel policies, and exposes a Sanctum-aware API that optionally links created bookings to authenticated users.

## Stack & Architecture
- **Laravel 10** with Breeze scaffolding for authentication and Sanctum for API tokens.
- **Filament v3** panel registered at `/admin` with Booking & User resources (User navigation hidden for staff via policy + resource guard).
- **MySQL / MariaDB** primary target (SQLite is used automatically in tests via `.env.testing`).
- Domain models: `User` (role enum) and `Booking` (creator relation). Policies protect CRUD abilities.
- Optional rate-limiter `booking-submissions` throttles public API calls to 20/min/IP.

## Getting Started
1. `composer install`
2. Copy env file: `cp .env.example .env` (or `copy` on Windows).
3. Update `.env` with your MySQL credentials (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) and APP_URL.
4. Generate key: `php artisan key:generate`
5. Run migrations and seed demo accounts: `php artisan migrate --seed`
6. Install frontend deps: `npm install`
7. Build assets (or run `npm run dev` during development): `npm run build`
8. Start the app: `php artisan serve` and visit `http://localhost:8000`

> Tests use SQLite in-memory via `.env.testing`, so no extra DB setup is required when running `php artisan test`.

## Default Accounts
| Role  | Email              | Password   |
|-------|-------------------|------------|
| Admin | `admin@example.com` | `Admin123!` |
| Staff | `staff@example.com` | `Staff123!` |

Admins can manage both Users and Bookings. Staff can only work with Bookings and never see the User resource in the Filament navigation.

## Filament Admin Panel
- URL: `http://localhost:8000/admin`
- Login with the seeded accounts above (Breeze login screens are still available if you want to create extra staff users).
- Booking Resource: rich form with validation, filters by status/date, and actions for view/edit/delete.
- User Resource: restricted to admins, includes role selector, password confirmation, and safeguards against deleting yourself from the table action.

## Public Booking Page (Blade)
- URL: `http://localhost:8000/book`
- Built with the Breeze guest layout + vanilla JS that calls the public `POST /api/bookings` endpoint.
- Displays inline validation messages coming from the API response and a success banner when the booking is accepted.

## Booking API (`POST /api/bookings`)
- Authentication: open to the public, but if a Sanctum bearer token is present the booking will store `created_by`.
- Rate limit: `throttle:booking-submissions` (20 req/min per IP).
- Validation rules:
  - `customer_name`: required|string|max:255
  - `phone`: required|string|max:30
  - `booking_date`: required|date|after_or_equal:today (accepts `YYYY-MM-DD HH:MM:SS` or ISO 8601)
  - `service_type`: required|string
  - `notes`: nullable|string
- Successful response (`201`):
```json
{
  "success": true,
  "message": "Booking created",
  "data": {
    "id": 123,
    "customer_name": "Ahmed Ali",
    "phone": "+201234567890",
    "booking_date": "2025-12-01 14:30:00",
    "service_type": "Haircut",
    "notes": "Please be on time",
    "status": "pending"
  }
}
```
- Example request:
```bash
curl -X POST http://localhost:8000/api/bookings \
  -H "Accept: application/json" \
  -d '{
    "customer_name": "Ahmed Ali",
    "phone": "+201234567890",
    "booking_date": "2025-12-01 14:30:00",
    "service_type": "Haircut",
    "notes": "Please be on time"
  }'
```
- Optional Sanctum token: `Sanctum::actingAs($user)` in tests or run `php artisan tinker` then `User::first()->createToken('api')->plainTextToken` and send `Authorization: Bearer <token>`.

## Database Reference
### users
`id, name, email, password, role enum(admin/staff), timestamps`

### bookings
`id, customer_name, phone, booking_date (datetime), service_type, notes, status enum(pending|confirmed|cancelled), created_by -> users.id nullable, timestamps`

Seeder creates two demo users plus sample bookings for each role.

## Testing
Run the complete suite (Feature + Unit + Filament/Livewire tests):
```
php artisan test
```
Key coverage:
- Admins can create/update/delete users via Filament; staff receive HTTP 403 when hitting `/admin/users`.
- Booking API happy path + validation failure scenarios.
- Breeze auth scaffolding tests remain for login/registration flows.

## Assumptions & Notes
- Project targets MySQL/MariaDB in production; adjust `.env` before running migrations.
- Staff registrations created through the Breeze form automatically get the `staff` role.
- The Filament panel is the primary administration UI; public websites (extra credit) can call the API endpoint directly.
- Rate limiting is intentionally conservative; tweak `RouteServiceProvider::boot()` if needed.

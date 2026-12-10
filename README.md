# BIT-Y3-G1--224014222---bridal_makeup-
Brides book makeup artists; artists manage schedules. Entities:
# Online Bridal Makeup Booking

Student: SHUTIYIMANA CARMEN — 224014222

## Requirements
- XAMPP with Apache and MySQL
- PHP 5.6 or later
- MySQL/MariaDB

## Setup
1. Copy this project to `D:\xammp\htdocs\bridal_makeup`.
2. Start Apache and MySQL from the XAMPP control panel.
3. Import `database/schema.sql`, then `database/seed.sql`, in phpMyAdmin or with:
   `D:\xammp\mysql\bin\mysql.exe -u root < database/schema.sql`
   `D:\xammp\mysql\bin\mysql.exe -u root < database/seed.sql`
4. Update `config/database.php` if MySQL credentials differ.
5. Open `http://localhost/bridal_makeup/public/`.

Default credentials:
- Admin: `admin@bridal.local` / `password123`
- Client: `aline@example.com` / `password123`

## Routes
- `?page=home` — public catalog
- `?page=register` / `?page=login`
- `?page=book` — create booking
- `?page=bookings` — client bookings and cancellation
- `?page=admin&entity=artists|services|users|bookings` — administrator CRUD
- `api/services.php?search=bridal` — JSON live-search endpoint

## Security
Passwords use `password_hash()` and `password_verify()`. Form submissions use CSRF tokens. Output uses `htmlspecialchars()`. PDO prepared statements handle database values. Server-side validation covers required fields, formats, dates, roles, and positive numeric values.

## Test evidence
Run functional checks in `TEST_PLAN.md`. Record pass/fail and screenshots as evidence for submission. Browser console/network evidence should include the live JSON response and the absence of PHP/PDO errors.

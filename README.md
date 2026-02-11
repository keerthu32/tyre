# Tyre - PHP-Only Vehicle Service Finder

This project is a complete **PHP + MySQL** implementation for finding nearby car/bike service centers during normal and emergency scenarios.

## ✅ What was changed based on your instruction
- No Google Maps API key usage.
- Google Maps is integrated through direct map URLs and embeddable map links (no API SDK).
- Location-based search is done using user-provided latitude/longitude and pure PHP Haversine distance calculation.
- Full set of project files added (authentication, search, emergency, complaints, admin panel).

## Modules Included
1. User Registration & Login
2. Vehicle Selection (Car/Bike)
3. Location-Based Service Search
4. Service Center Details with Contact + Google Map
5. Emergency Assistance
6. Complaint Management
7. Admin Panel

## Security Implemented
- Password hashing with `password_hash(..., PASSWORD_BCRYPT)`
- `password_verify` during login
- Prepared statements using PDO
- Input validation/sanitization
- Session-based authentication and role checks

## Project Files
- `config.php` - database and session configuration
- `functions.php` - common helpers, Haversine, auth guards, layout
- `init.sql` - schema + seed data
- `index.php` - route to login/dashboard
- `register.php` - user signup
- `login.php` - user login
- `logout.php` - end session
- `dashboard.php` - module entry point
- `services.php` - nearby service search (PHP Haversine)
- `service_detail.php` - contact/details page
- `emergency.php` - nearest center for urgent requests
- `complaints.php` - complaint submission + tracking
- `admin.php` - admin monitoring and complaint status updates

## Setup
1. Create DB/tables and seed data:
   ```sql
   SOURCE init.sql;
   ```
2. Configure DB credentials in `config.php`.
3. Serve directory with PHP:
   ```bash
   php -S localhost:8000
   ```
4. Open `http://localhost:8000`.

## Default Admin Login
- Email: `admin@tyre.local`
- Password: `admin123`

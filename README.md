# Serenity Spa – Spa Booking Management System (Laravel 10)

Complete project (Admin panel + User panel). Only `vendor/` is missing – install it with Composer.

## Run (Laragon)
1. Extract this folder to `C:\laragon\www\SpaBooking`
2. Laragon -> Start All, then create a MySQL database named `spa_db`
   (HeidiSQL / phpMyAdmin -> Create database `spa_db`)
3. Open Laragon Terminal inside the folder and run:
   ```
   composer install
   php artisan migrate --seed
   php artisan serve
   ```
4. Open http://127.0.0.1:8000  (or http://spabooking.test with Laragon auto virtual host)

`.env` is already configured (DB_DATABASE=spa_db, user root, empty password, APP_KEY set).
If your MySQL password is not empty, change DB_PASSWORD in `.env`.

## Logins (username = email)
| Panel | Login-page tab | Email         | Password |
|-------|----------------|---------------|----------|
| Admin | Admin          | admin@spa.com | admin123 |
| User  | User           | user@spa.com  | user123  |

New customers can register from the Register page.

## Already done for you
- `role` middleware registered in app/Http/Kernel.php
- RouteServiceProvider HOME set to `/`
- Migrations: users (contact, role), treatments, therapists, bookings
- Advanced CSS: public/css/app.css

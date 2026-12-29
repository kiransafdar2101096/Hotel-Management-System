# Hotel Management System

A small admin panel for managing hotel rooms, guests and bookings.
Built with Laravel 13, MySQL, Blade, and plain HTML and CSS. It uses no JavaScript, so Node.js is not needed.

## Features

- Simple public landing page showing room types and starting prices
- Admin login and logout with hashed passwords
- Dashboard with room and booking totals and the latest bookings
- Rooms: add, view, edit and delete
- Guests: add and view
- Bookings: create, view, edit and cancel, with the price calculated on the server
- Overlapping bookings for the same room are rejected

## Requirements

- PHP 8.4.1 or newer with the `pdo_mysql`, `mbstring`, `openssl`, `curl`, `fileinfo` and `zip` extensions
- Composer 2
- MySQL 8

On Windows, [Laragon](https://laragon.org) and [XAMPP](https://www.apachefriends.org) bundle PHP and a database.
Check that the bundled PHP is 8.4.1 or newer. [Composer](https://getcomposer.org) may need a separate install.

## Installation

Run all commands in the project folder.

1. Install the PHP packages:

   ```
   composer install
   ```

2. Create the database in MySQL:

   ```sql
   CREATE DATABASE hotel_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. If there is no `.env` file yet, copy the example and generate a key:

   ```
   cp .env.example .env
   php artisan key:generate
   ```

4. Edit `.env`:

   | Setting | Meaning |
   |---|---|
   | `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Your MySQL connection |
   | `ADMIN_EMAIL`, `ADMIN_PASSWORD` | The admin account to create |
   | `APP_TIMEZONE` | Your timezone, for example `Europe/London`. It decides what "today" is |
   | `HOTEL_CURRENCY` | Symbol shown in front of prices |

5. Create the tables and the admin account:

   ```
   php artisan migrate --seed
   ```

6. Start the application and open <http://localhost:8000>:

   ```
   php artisan serve
   ```

Log in with your `ADMIN_EMAIL` and `ADMIN_PASSWORD`. Then add a room, add a guest and create a booking.
The seeder creates only the admin account, no sample rooms or guests.

## Useful commands

| Command | What it does |
|---|---|
| `php artisan migrate` | Create or update the tables |
| `php artisan db:seed` | Create the admin, or update its password from `.env` |
| `php artisan migrate:fresh --seed` | **Deletes all data**, then recreates the tables and the admin |
| `php artisan test` | Run the automated tests |

The tests use a separate database, which is wiped on every run. Create it once:

```sql
CREATE DATABASE hotel_management_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

## Database

| Table | Columns | Relationships |
|---|---|---|
| `users` | name, email, password | Admin accounts |
| `rooms` | room_number, type, price_per_night, status | Has many bookings |
| `guests` | name, email, phone, address | Has many bookings |
| `bookings` | guest_id, room_id, check_in, check_out, total_price, status | Belongs to a guest and a room |

## How it works

- **Room status:** you set a room to *available* or *maintenance*. *Occupied* appears automatically while a
  confirmed booking covers tonight.
- **Creating a booking:** choose dates first, and the form then lists only the rooms that are free.
  Availability is checked again when saving, with the room locked, so two admins cannot book it at once.
- **Same-day changeover:** a new guest can check in on the day the previous guest checks out.
- **Price:** nights x price per night. Editing the room or dates recalculates it at the room's current price.
  Changing only the guest keeps the agreed price.
- **Cancelling:** the booking stays in the history and its dates become free again.
  Cancelled and completed bookings cannot be changed.
- **Deleting rooms:** a room that has any bookings cannot be deleted. Set it to maintenance instead.

## Project structure

```
app/Http/Controllers   Handle each page and form
app/Http/Requests      Validation rules
app/Models             Eloquent models, relationships and availability queries
config/hotel.php       Currency and admin settings
database/migrations    Table definitions
database/seeders       Creates the admin account
public/css/style.css   All styling
resources/views        Blade templates
routes/web.php         All routes
tests/Feature          Automated tests
```

Before putting this online, set `APP_ENV=production` and `APP_DEBUG=false`, and point the web server at the `public` folder.

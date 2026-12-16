# Company Profile + Online Booking

Company profile website with a real online booking system, built with PHP and MySQL. The demo brand is a fictional premium barbershop, **ARKA Barbershop & Grooming** (Jakarta), with services, barbers and sample bookings seeded so the whole flow can be tried right away. The same structure fits clinics, studios, salons, cafes and other appointment-based businesses.

## Features

- **Company profile landing page** — hero, about, services with prices pulled from the database, barber profiles, gallery, testimonials, location, opening hours and contact
- **Online booking** — customers pick a service, a barber, a date and a time slot; taken slots are crossed out live via an availability endpoint (`slots.php`)
- **No double booking** — availability is checked again on submit inside a database transaction that locks the barber row, so two customers cannot take the same barber + date + time slot; rejected or completed bookings free the slot again
- **Booking code** — every booking gets a confirmation code (e.g. `ARKA-AB12CD`) shown on the confirmation page
- **Status check** — customers can look up their booking status (waiting for confirmation, approved, rejected, completed) by code, no account needed
- **Admin panel** — login with hashed password (`password_hash` / `password_verify`) and sessions
  - Dashboard: today's schedule, bookings waiting for confirmation, monthly completed count and revenue
  - Approve, reject or mark bookings as completed
  - All bookings with status/date filters and search by code, name or phone
  - Manage services (name, description, price, duration, active flag)
  - Manage barbers/staff (name, specialty, bio, active flag)
  - Services or barbers that already have bookings are deactivated instead of deleted, keeping history intact
- **Bundled Bootstrap 5** — CSS and JS are included in the repo, no CDN or build step required

## Demo account

| Role  | Username | Password   |
|-------|----------|------------|
| Admin | `admin`  | `admin123` |

Change this before using the system for a real business. Sample bookings use codes `ARKA-DEMO01` to `ARKA-DEMO06` and dates relative to the import day, so the dashboard and status check have data immediately.

## Running it locally (XAMPP)

1. Copy this folder into `htdocs`, for example `htdocs/arka-barbershop`.
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin and import `db_arka_barbershop.sql`. It creates the `db_arka_barbershop` database, 4 tables and the demo data.
4. `koneksi.php` already points at the XAMPP defaults (`localhost`, user `root`, empty password, database `db_arka_barbershop`).
5. Open `http://localhost/arka-barbershop/` for the website and `http://localhost/arka-barbershop/login.php` for the admin panel.

## Deploying to shared hosting (InfinityFree-style)

1. Create a MySQL database in the hosting control panel and import `db_arka_barbershop.sql` through its phpMyAdmin. On hosts that do not allow `CREATE DATABASE`, remove the first two lines of the SQL file and import into the database you created.
2. Copy `koneksi.example.php` values into `koneksi.php` using the host, username, password and database name from the control panel.
3. Upload all files to `htdocs` (or a subfolder) via the file manager or FTP.
4. Log in as admin and change the demo password hash in `tb_admin`, or update it with a new `password_hash` value.

## Project structure

```
index.php           Landing page / company profile
booking.php         Booking form with live slot availability
slots.php           JSON endpoint: taken slots for a barber + date
konfirmasi.php      Booking confirmation with code
cek-booking.php     Public booking status check by code
login.php           Admin login
logout.php          Admin logout
auth.php            Admin session guard
koneksi.php         Database connection (local defaults)
koneksi.example.php Database connection template for shared hosting
functions.php       Shared helpers (currency, status labels, time slots, booking codes)
header.php          Public layout header + navigation
footer.php          Public layout footer
style.css           ARKA theme (dark charcoal + brass)
admin/
  index.php         Dashboard: stats, today's schedule, pending bookings
  booking.php       All bookings with filters and search
  aksi-booking.php  Approve / reject / complete handler
  layanan.php       Service management
  barber.php        Barber/staff management
  header.php        Admin layout + sidebar
  footer.php        Admin layout footer
db_arka_barbershop.sql  Schema + seed data
css/ js/            Bundled Bootstrap 5
```

## Tech stack

- PHP 8 (procedural, mysqli with prepared statements)
- MySQL / MariaDB (InnoDB, foreign keys, transactions)
- Bootstrap 5 (bundled) + custom CSS
- Vanilla JavaScript for live slot availability

## License

MIT — see [LICENSE](LICENSE).

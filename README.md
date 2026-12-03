# Rent Karwalo – Car Rental Web App

A car rental booking system built as a Semester 5 (TY) college project in 2018. Customers browse cars, pick rental dates, add cars to a cart and confirm bookings. Admins manage the fleet and track bookings and revenue.

**Live demo:** http://rent-karwalo.free.nf/

**Demo customer login:** `demo1@example.com` / `123456789` (or register a new account)

## Features

**Customer**
- Browse available cars with rates, images and details
- Pick booking and return dates; availability is checked against existing bookings
- Cart with per-day cost, 40% booking amount and total
- Register / log in, view bookings, cancel pending bookings
- Contact form

**Admin**
- Add new cars (with image upload) and edit existing ones
- View bookings, filter by status, search and mark them completed
- Daily collection report

## Tech stack

PHP (PDO), MySQL/MariaDB, Bulma CSS, jQuery, Font Awesome.

## Security updates (2026)

The original 2018 code was updated before it was published:
- All SQL queries use prepared statements (no SQL injection)
- Passwords are hashed with `password_hash` / `password_verify`
- Admin pages and admin actions require an admin session
- Customers can only cancel their own bookings
- Uploaded car images are checked to be real images and get random filenames
- User-supplied values shown in pages are HTML-escaped
- Database credentials moved out of the code into `config.php` (not committed)

## Run locally (XAMPP)

1. Copy the project into `htdocs/`.
2. In phpMyAdmin, create a database named `ty` and import `ty.sql`.
3. Open `http://localhost/<folder>/homepage.php`.

With no `config.php`, the app connects to `localhost` as `root` with no password (the XAMPP default).

## Deploy (InfinityFree or any PHP + MySQL host)

1. Create a hosting account and a MySQL database in the control panel.
2. Open phpMyAdmin from the control panel and import `ty.sql`.
3. Copy `config.sample.php` to `config.php` and fill in the database host, name, username and password from the control panel.
4. Upload every project file (including `config.php` and `.htaccess`) into `htdocs/` with the File Manager or FTP.
5. Visit your site. The root URL opens `homepage.php`.

## Team

Sharifa Tungekar, Shalu Singh and Shubhanshu Shukla

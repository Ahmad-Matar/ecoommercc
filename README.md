# NOVA Store — Laravel 12

Bilingual (Arabic/English) dark-theme general e-commerce starter with product catalog, session cart, cash-on-delivery checkout, stock deduction, and a basic admin area.

## Requirements
- PHP 8.2+ with extensions required by Laravel 12
- Composer 2
- MySQL 8+
- XAMPP (Apache is optional; Laravel's dev server is used below)

## Install on Windows / XAMPP
1. Extract the ZIP.
2. Open a terminal in the project folder.
3. Create a MySQL database named `general_store` using phpMyAdmin.
4. Run:
   ```bash
   composer install
   copy .env.example .env
   php artisan key:generate
   ```
5. Ensure `.env` has your MySQL username/password and database name.
6. Set the admin password hash. Generate a hash:
   ```bash
   php artisan tinker
   >>> Hash::make('YourStrongPasswordHere')
   ```
   Copy the output into `ADMIN_PASSWORD_HASH` in `.env`. Set `ADMIN_EMAIL` too.
7. Run:
   ```bash
   php artisan migrate --seed
   php artisan serve
   ```
8. Open http://127.0.0.1:8000

## Admin
Visit `/admin/login` and sign in using `ADMIN_EMAIL` and the password whose hash is in `ADMIN_PASSWORD_HASH`. Do not deploy with a blank/default admin password hash. The fallback is intentionally only for local preview; set a strong hash in `.env`.

## Features
- Arabic/English language toggle (product names/descriptions support both)
- Search and category filter
- Product detail pages
- Cart add/update/remove
- Checkout with delivery details and cash on delivery
- Transaction-safe stock validation and deduction
- Admin dashboard, product create/delete, order listing/status updates

## Notes / production checklist
This is a runnable starter, not a production-audited commerce platform. Before public deployment add customer authentication/order history, CSRF/rate limiting review, image upload validation/storage, pagination and search tuning, automated tests, backups, HTTPS, proper admin user management with hashed credentials, and a real payment gateway only if required. Configure currency, delivery fees, tax, privacy/terms, and local legal requirements.

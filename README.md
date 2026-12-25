# Blaze & Bun

A flame-grilled burger restaurant website — browsing, ordering, and a basic account system (login/register, OTP verification, order placement).

## Stack

- PHP 8+ (no framework)
- SQLite via PDO (zero-config — schema + seed data are created automatically on first run)
- Plain HTML/CSS/JS front end

## Requirements

- PHP 8.0+ with the `pdo_sqlite` extension enabled

## Running locally

From the project root:

```
php -S 127.0.0.1:8000
```

Then open `http://127.0.0.1:8000/index.php`.

On first run, `database/blazebun.sqlite` is created automatically and seeded with categories, menu items, build-your-own options, and a default admin account.

## Default admin account (local/dev only)

- Email: `admin@blazeandbun.com`
- Password: `BlazeAdmin!2026`

Change this password after first login. Do not use this default in any public/production deployment.

## Notes

- Email sending is stubbed out (`config/mailer.php`). OTP codes are written to `storage/otp_log.txt` and shown on-screen in dev mode instead of being emailed — wire up a real mail provider before deploying publicly.
- `database/` and `storage/` are git-ignored; they're generated/local and shouldn't be committed.

## Project structure

```
index.php, menu.php, about.php, contact.php   Public pages
login.php, register.php, verify-otp.php, ...  Account flow
account/                                       Logged-in user pages
admin/                                         Admin dashboard
api/                                           Backend endpoints (e.g. order creation)
config/                                        DB, auth, mailer, helpers, bootstrap
includes/                                      Shared header/footer partials
assets/                                        CSS, JS, images, fonts
```

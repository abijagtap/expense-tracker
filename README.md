# ExpenseFlow — Laravel Expense Tracker

A clean Laravel 12 + MySQL personal expense tracker built with Blade and Tailwind CSS via CDN.

## Included

- User registration: name, contact, email, password, gender
- Secure session login/logout
- Forgot password + reset password flow
- Dashboard with current-month and all-time totals
- Expense CRUD: date, item, amount, category, payment method, notes
- Expense search and filters
- Pagination
- Per-user expense isolation
- Profile editing
- Change password
- Responsive desktop/mobile UI
- CSRF protection, validation, password hashing, login/register throttling

## Requirements

- PHP 8.2+
- Composer
- MySQL 5.7+/8.x or compatible MariaDB
- PHP extensions required by Laravel (PDO/MySQL, Mbstring, OpenSSL, XML, Ctype, JSON, etc.)

This project targets Laravel 12 because it supports PHP 8.2. Laravel 13 requires PHP 8.3+.

## 1. Put the project in your web root

For example:

`/var/www/html/expense-tracker`

or your existing Apache localhost directory.

## 2. Install dependencies

Open a terminal in the project folder:

```bash
composer install
```

If Composer is not installed:

```bash
sudo apt update
sudo apt install composer
```

Then verify:

```bash
composer --version
```

## 3. Create the environment file

```bash
cp .env.example .env
php artisan key:generate
```

## 4. Create the MySQL database

Using MySQL:

```sql
CREATE DATABASE expense_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Then update `.env` if your MySQL username/password differs:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=expense_tracker
DB_USERNAME=root
DB_PASSWORD=
```

## 5. Run migrations

```bash
php artisan migrate
```

This creates `users`, `password_reset_tokens`, `sessions`, and `expenses`.

## 6. Start Laravel locally

The easiest development method is:

```bash
php artisan serve
```

Then open:

`http://127.0.0.1:8000`

If you prefer Apache/Nginx, point the site's document root to the project's `public/` directory. Do not point it at the project root.

## 7. Password reset on localhost

The default `.env.example` uses:

```env
MAIL_MAILER=log
```

So reset emails are written to:

`storage/logs/laravel.log`

For real email delivery, configure an SMTP mailer in `.env` and change `MAIL_MAILER=smtp`.

## Useful commands

```bash
php artisan migrate
php artisan migrate:fresh
php artisan route:list
php artisan optimize:clear
php artisan config:clear
php artisan view:clear
```

## Suggested Apache setup

If your project is at `/var/www/html/expense-tracker`, the document root should be:

`/var/www/html/expense-tracker/public`

The Apache rewrite file is already included in `public/.htaccess`.

## Security notes

Expenses are always queried through the authenticated user and update/delete operations verify ownership. Passwords are hashed by Laravel, forms use CSRF protection, and authentication endpoints have request throttling.

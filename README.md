# ExpenseFlow — Personal income and expense tracker

ExpenseFlow is a Laravel 12 and MySQL app for tracking personal finances in English or Marathi. Each account has its own income, expenses, category suggestions and balance. Family members can use the same installation with separate logins.

## Using ExpenseFlow

- **Dashboard** shows all-time income, expenses and balance, current-month spending, recent expenses and quick links to add entries.
- **Income** records salary, daily shop sales, monthly earnings and other receipts. Enter the date, source and amount. Category, payment method and notes are optional. Record each receipt once to avoid counting daily sales again as a monthly total.
- **Expenses** records purchases and bills. Both entry lists support editing, deletion, search, category and date filters, and pagination.
- **Categories** suggest common choices and previously used values for that account and module. Start typing to narrow the list or enter a new category.
- **Balance** combines both histories, newest first. Income increases the balance and expenses reduce it. Changes to older records automatically affect subsequent balances. The opening balance includes everything before the start date. The closing balance includes the opening balance plus income minus expenses through the selected end date.
- **Profile** supports editing account details and changing passwords. Registration, login, logout and password reset are included.

For example, ₹70,000 received on 31 December carries into January. After an ₹800 expense on 1 January, the January view shows ₹70,000 opening, ₹0 income, ₹800 expenses and ₹69,200 closing.

### Downloads

Apply any filters first, then choose **Export CSV** or **Export Excel** above the Income, Expenses or Balance table. Downloads include every matching page for the signed-in account in the displayed order. Clear filters to download the entire history.

CSV uses UTF-8 with a byte order mark for Marathi text. Excel workbooks (`.xlsx`) store amounts as numbers. Income and expense files include categories, payment methods and notes. Balance exports contain dates, descriptions, signed amounts and running balances, including the effect of earlier transactions.

### Language and mobile app

Switch between English and Marathi using the language selector. Both forms accept Marathi descriptions, categories, notes and digits in amounts. Enter amounts without thousands separators, for example `७००००.५०`. Use UTF-8 (`utf8mb4`) for the database.

To install the progressive web app (PWA), open the site over HTTPS on a supported device and choose **Install app** or **Add to Home Screen** from the browser menu. Reopen the installed app online after deployment to load updates. The service worker caches an offline information page only. Viewing records, saving entries and exporting files require a connection.

## Upgrading an existing expense-only installation

Back up the database and keep the existing `.env` and application key. Deploy the updated files and choose one method to add the income table.

- With terminal access, run `php artisan migrate` after checking pending migrations.
- With phpMyAdmin, select the existing database and import [database/incomes.sql](database/incomes.sql) once. This creates the income table and records the migration. Skip this import if the table already exists.

Run `php artisan optimize:clear` if the deployment uses cached routes or views. Balance and exports require no additional tables. Existing expenses count toward the balance immediately.

## Requirements

- PHP 8.2+
- Composer
- MySQL 8.0+ or MariaDB 10.2+ with window functions for running balances
- PHP extensions required by Laravel (PDO/MySQL, Mbstring, OpenSSL, XML, Ctype, JSON, etc.)
- PHP Zip extension (ZipArchive) for Excel exports
- Internet access for Tailwind CSS via CDN

This project targets Laravel 12 because it supports PHP 8.2. Laravel 13 requires PHP 8.3+.

## Fresh installation

### 1. Put the project in your web root

For example:

`/var/www/html/expense-tracker`

or your existing Apache localhost directory.

### 2. Install dependencies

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

### 3. Create the environment file

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Create the MySQL database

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

### 5. Run migrations

```bash
php artisan migrate
```

This creates `users`, `password_reset_tokens`, `sessions`, `expenses`, `incomes` and cache tables.

### 6. Start Laravel locally

The easiest development method is:

```bash
php artisan serve
```

Then open:

`http://127.0.0.1:8000`

If you prefer Apache/Nginx, point the site's document root to the project's `public/` directory. Do not point it at the project root.

### 7. Password reset on localhost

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
php artisan route:list
php artisan optimize:clear
php artisan config:clear
php artisan view:clear
```

## Suggested Apache setup

If your project is at `/var/www/html/expense-tracker`, the document root should be:

`/var/www/html/expense-tracker/public`

The Apache rewrite file is already included in `public/.htaccess`.

## Verification

Run these checks with PHP SQLite enabled. They use temporary in-memory databases.

```bash
php tests/expense-pagination.php
php tests/income-balance.php
```

## Security notes

Income, expenses, balances and exports are queried through the authenticated user and update/delete operations verify ownership. Passwords are hashed by Laravel, forms use CSRF protection, and authentication endpoints have request throttling.

# QR Attendance Management System

A production-style admin attendance system built with **Laravel 12**, **MySQL**, **Tailwind CSS v4**, and a browser-based **QR code scanner**.

Only admins can log in. Each person registered gets a **single, permanent QR code**. Attendance is recorded by scanning that code, and the system automatically computes **PRESENT / ABSENT** for any selected date based on whether the code was scanned that day.

---

## Features

- **Admin authentication** — login/logout (with confirmation modal), CSRF + session protection, route middleware.
- **Person management** — add / view / edit / delete people with confirmation modals.
- **Permanent QR codes** — a secure unique token (`attendance-person:<uuid>`) is generated per person; display, download (SVG), and print views.
- **QR scanner** — live camera scanning on desktop and mobile (`html5-qrcode`), scan frame animation, duplicate-scan prevention, success / already-recorded / invalid toasts.
- **Attendance logic** — one record per person per day (`UNIQUE(person_id, attendance_date)`). People without a scan on the selected date are automatically **ABSENT**.
- **Dashboard** — total people, present today, absent today, attendance rate, recent scans.
- **Attendance data table** — search by name, filter by date and status, pagination.
- **Excel export** — exports the currently filtered attendance report (Maatwebsite/Laravel-Excel).
- **Toast notifications** for every action.

## Tech Stack

| Layer     | Tech                                            |
|-----------|-------------------------------------------------|
| Backend   | Laravel 12 (PHP 8.2+)                           |
| Database  | MySQL 8 (InnoDB)                                |
| Frontend  | Blade + Tailwind CSS v4 (Vite)                  |
| QR scan   | `html5-qrcode` (camera)                         |
| QR gen    | `simplesoftwareio/simple-qrcode` (SVG backend)  |
| Excel     | `maatwebsite/excel`                             |

---

## Setup

### 1. Requirements

- PHP 8.2+
- Composer 2
- Node.js 18+ / npm
- MySQL 8 running (e.g. via WAMP), with the `qr_attendance` database created:

```sql
CREATE DATABASE qr_attendance CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Install dependencies & configure

```bash
composer install
npm install
cp .env.example .env        # if .env is missing
php artisan key:generate
```

Set your database credentials in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=qr_attendance
DB_USERNAME=root
DB_PASSWORD=
```

> **Note:** this project forces the `InnoDB` engine in `config/database.php`
> (`'engine' => 'InnoDB'`). WAMP's MySQL defaults to **MyISAM**, which rejects
> the `unique` indexes used here (max key length 1000 bytes). Do not remove this
> setting.

### 3. Migrate, seed, build

```bash
php artisan migrate
php artisan db:seed
npm run build
```

### 4. Run

```bash
php artisan serve
```

Open **http://127.0.0.1:8000/login**.

---

## Default Admin Account

Seeded by `database/seeders/AdminUserSeeder.php`:

| Email             | Password    |
|-------------------|-------------|
| `admin@example.com` | `admin12345` |

To change them, edit `database/seeders/AdminUserSeeder.php` and re-run:

```bash
php artisan db:seed
```

The password is hashed with `bcrypt`. **Change these credentials in production.**

---

## How Attendance Works

1. Admin adds a person → a unique QR code is generated once and stored.
2. The person scans their QR at the QR Scanner page → attendance is recorded for today.
3. Scanning the same code again on the same day is ignored ("Already Recorded").
4. On any date, the report is generated dynamically:
   - `People + selected date + attendance records`
   - Scanned that day → **PRESENT**
   - Not scanned that day → **ABSENT**

## Routes

```
GET  /login              Admin login
POST /login              Authenticate
POST /logout             Logout (confirmation modal)
GET  /dashboard          Dashboard
GET  /people             People list
GET  /people/create      Add person form
POST /people             Store person (+ QR generation)
GET  /people/{person}    Person details & QR code
GET  /people/{person}/edit
PUT  /people/{person}    Update person
DELETE /people/{person}  Delete person
GET  /people/{person}/qr/download   Download QR (SVG)
GET  /people/{person}/qr/print      Print QR
GET  /qr-scanner         QR scanning page
POST /qr-scanner/scan    Record attendance from a scanned code (JSON)
GET  /attendance         Attendance report (search / date / status filters)
GET  /attendance/export  Export filtered report to Excel
```

## Database Schema

### users (Laravel default)

`id, name, email, email_verified_at, password, remember_token, timestamps`

### people

```sql
id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
full_name  VARCHAR(255) NOT NULL
qr_code    VARCHAR(255) NOT NULL UNIQUE
timestamps
```

### attendances

```sql
id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
person_id        BIGINT UNSIGNED NOT NULL  -- FK -> people.id (cascade delete)
attendance_date  DATE NOT NULL
scanned_at       DATETIME NOT NULL
timestamps

UNIQUE KEY (person_id, attendance_date)
KEY (attendance_date, person_id)
```

## Testing

```bash
php artisan test
```

22 feature tests cover auth, person CRUD + QR generation, scanning, duplicate prevention, date filtering, present/absent logic, and Excel export.

## Notes

- The camera requires a **secure context**: HTTPS or `http://localhost` / `127.0.0.1`.
- QR codes contain only a random UUID token — no personal or sensitive data.
- `php artisan storage:link` is not required (QR codes are rendered inline, not stored on disk).
# QR-Attendance-Laravel

# Employee Management System

## Features

- Laravel REST API backend
- Laravel Sanctum authentication
- Employee CRUD
- Employee search
- Pagination
- CSV export
- Vue 3 frontend
- MySQL database
- Database seeder with demo credentials
- ERD
- Backend-to-frontend integration flowchart

## Requirements

- PHP 8.4+
- Composer
- Node.js 20+
- MySQL 8+
- Laravel 12

## Setup

```bash
cd employee-app
composer install
cp .env.example .env
php artisan key:generate
```

Update `.env` with your MySQL credentials.

```bash
php artisan migrate
php artisan db:seed
npm install
php artisan serve &
npm run dev
```

Visit **http://localhost:8000** — that's the whole app, frontend and
backend, on one origin.

**Seeded login:** `admin@example.com` / `password`
**Seeded data:** 60 sample employees across 6 departments

### Production build

```bash
npm run build      # outputs to public/build
php artisan serve  # Laravel serves the built assets directly, no Vite dev server needed
```

## API endpoints

| Method | Endpoint                     | Auth | Description                          |
|--------|-------------------------------|------|---------------------------------------|
| POST   | /api/register                 | No   | Create a new user                     |
| POST   | /api/login                    | No   | Login, returns Sanctum token          |
| POST   | /api/logout                   | Yes  | Revoke current token                  |
| GET    | /api/user                     | Yes  | Current authenticated user            |
| GET    | /api/employees                | Yes  | List employees (search, pagination)   |
| POST   | /api/employees                | Yes  | Create employee                       |
| GET    | /api/employees/{id}           | Yes  | Show employee                         |
| PUT    | /api/employees/{id}           | Yes  | Update employee                       |
| DELETE | /api/employees/{id}           | Yes  | Delete employee                       |
| GET    | /api/employees/export/csv     | Yes  | Stream CSV export (honors filters)    |

Query params for `GET /api/employees` and the CSV export:
`search`, `department`, `status`, `sort_by`, `sort_dir`, `per_page`, `page`

## Architecture

See `docs/database-erd.svg` and `docs/integration-flowchart.svg`.

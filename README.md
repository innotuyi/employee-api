# Employee Management API

A RESTful API built with Laravel for managing employee records. Includes JWT authentication, MySQL database support, input validation, unit tests, and Docker setup.

## Features

- JWT-based authentication (register, login, logout, refresh)
- Full CRUD operations for employee records
- MySQL database with migrations and seeders
- Request validation with clear error responses
- Pagination, search, and department filtering
- Docker Compose setup for local development
- PHPUnit feature tests

## Tech Stack

- PHP 8.2+
- Laravel 12
- MySQL 8
- JWT Auth (`php-open-source-saver/jwt-auth`)
- Docker & Docker Compose

## Requirements

**Docker (recommended)**
- Docker
- Docker Compose

**Local setup (without Docker)**
- PHP >= 8.2
- Composer
- MySQL 8

## Quick Start with Docker

You only need Docker installed. PHP and Composer are **not** required on your machine.

```bash
git clone <your-repo-url>
cd employee-api
docker compose up --build
```

On first startup, the app container automatically:
- Creates `.env` from `.env.example` (if missing)
- Installs Composer dependencies
- Generates the app key and JWT secret
- Runs migrations and seeds sample data
- Starts the API server

The API will be available at `http://localhost:8000/api`.

Default seeded admin user:
- Email: `admin@example.com`
- Password: `password`

### Docker commands

```bash
# Stop containers
docker compose down

# Rebuild after dependency or config changes
docker compose up --build

# Run tests inside the container
docker compose exec app php artisan test
```

## Local Setup (without Docker)

### 1. Install dependencies

```bash
composer install
```

### 2. Configure environment

```bash
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
```

Update `.env` with your MySQL credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=employee_api
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 3. Run migrations and seed data

```bash
php artisan migrate
php artisan db:seed
```

### 4. Start the development server

```bash
php artisan serve
```

API base URL: `http://localhost:8000/api`

## Running Tests

```bash
php artisan test
```

Tests use an in-memory SQLite database configured in `phpunit.xml`.

## Authentication

All employee endpoints require a valid JWT token in the `Authorization` header:

```
Authorization: Bearer <your-token>
```

### Register

```http
POST /api/auth/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

### Login

```http
POST /api/auth/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password123"
}
```

### Get current user

```http
GET /api/auth/me
Authorization: Bearer <token>
```

### Refresh token

```http
POST /api/auth/refresh
Authorization: Bearer <token>
```

### Logout

```http
POST /api/auth/logout
Authorization: Bearer <token>
```

## Employee Endpoints

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/employees` | List employees (paginated) | Yes |
| POST | `/api/employees` | Create employee | Yes |
| GET | `/api/employees/{id}` | Get single employee | Yes |
| PUT/PATCH | `/api/employees/{id}` | Update employee | Yes |
| DELETE | `/api/employees/{id}` | Delete employee (soft delete) | Yes |

### List employees

```http
GET /api/employees?search=alice&department=Engineering&per_page=10&page=1
Authorization: Bearer <token>
```

### Create employee

```http
POST /api/employees
Authorization: Bearer <token>
Content-Type: application/json

{
  "first_name": "Alice",
  "last_name": "Johnson",
  "email": "alice@company.com",
  "phone": "+1234567890",
  "department": "Engineering",
  "position": "Senior Developer",
  "salary": 85000,
  "hire_date": "2023-06-01"
}
```

### Update employee

```http
PUT /api/employees/1
Authorization: Bearer <token>
Content-Type: application/json

{
  "department": "Product",
  "position": "Tech Lead"
}
```

### Delete employee

```http
DELETE /api/employees/1
Authorization: Bearer <token>
```

## Response Format

### Success (single resource)

```json
{
  "message": "Employee created successfully.",
  "data": {
    "id": 1,
    "first_name": "Alice",
    "last_name": "Johnson",
    "full_name": "Alice Johnson",
    "email": "alice@company.com",
    "phone": "+1234567890",
    "department": "Engineering",
    "position": "Senior Developer",
    "salary": "85000.00",
    "hire_date": "2023-06-01",
    "created_at": "2026-06-28T12:00:00.000000Z",
    "updated_at": "2026-06-28T12:00:00.000000Z"
  }
}
```

### Validation error (422)

```json
{
  "message": "The email field is required.",
  "errors": {
    "email": ["The email field is required."]
  }
}
```

### Unauthorized (401)

```json
{
  "message": "Unauthenticated."
}
```

## HTTP Status Codes

| Code | Meaning |
|------|---------|
| 200 | OK |
| 201 | Created |
| 401 | Unauthorized |
| 404 | Not Found |
| 422 | Validation Error |
| 500 | Server Error |

## Project Structure

```
app/
├── Http/
│   ├── Controllers/Api/   # Auth & Employee controllers
│   ├── Requests/          # Form request validation
│   └── Resources/         # API response transformers
├── Models/                # User & Employee models
database/
├── migrations/            # Database schema
├── factories/             # Test & seed data factories
└── seeders/               # Database seeders
routes/
└── api.php                # API route definitions
tests/
└── Feature/               # Feature tests
```

## License

MIT

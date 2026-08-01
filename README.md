# Task Management REST API

A clean, secure, and scalable Task Management REST API built with Laravel.

The application allows authenticated users to manage their own projects and tasks, filter and search task lists, view dashboard statistics, and receive queued email notifications for upcoming and overdue tasks.

---

## Table of Contents

- [Key Features](#key-features)
- [Technical Stack](#technical-stack)
- [Architecture](#architecture)
- [Requirements](#requirements)
- [Installation](#installation)
- [Environment Configuration](#environment-configuration)
- [Running the Application](#running-the-application)
- [Queue and Scheduler](#queue-and-scheduler)
- [Authentication](#authentication)
- [API Endpoints](#api-endpoints)
- [Filtering, Search, and Pagination](#filtering-search-and-pagination)
- [API Response Format](#api-response-format)
- [Dashboard Statistics](#dashboard-statistics)
- [Email Notifications](#email-notifications)
- [Authorization and Security](#authorization-and-security)
- [Soft Deletes](#soft-deletes)
- [Testing](#testing)
- [Postman](#postman)
- [Code Quality](#code-quality)
- [Project Structure](#project-structure)
- [Design Decisions](#design-decisions)
- [Production Deployment Notes](#production-deployment-notes)
- [Troubleshooting](#troubleshooting)

---

## Key Features

### Authentication

- User registration
- User login
- User logout
- Current authenticated user endpoint
- Laravel Sanctum token authentication
- Password hashing
- International phone number validation
- Unique email and phone validation

### Projects

- Create projects
- List authenticated user's projects
- View a single owned project
- Update owned projects
- Soft delete owned projects
- Supported project statuses:
    - `active`
    - `completed`
    - `archived`

### Tasks

- Create tasks inside owned projects
- List tasks by project
- View a single task
- Update tasks
- Soft delete tasks
- Filter by status
- Filter by priority
- Search by title
- Pagination
- Scoped route binding
- Supported task statuses:
    - `todo`
    - `in_progress`
    - `done`
- Supported priorities:
    - `low`
    - `medium`
    - `high`

### Dashboard

- Total projects
- Active projects
- Total tasks
- Completed tasks
- Pending tasks
- Overdue tasks

### Background Processing

- Queued due-date reminder emails
- Queued overdue task emails
- Duplicate notification prevention
- Scheduled command execution every 15 minutes
- Retry and backoff configuration

### Quality and Documentation

- API Resources
- Form Requests
- Policies
- Service Layer
- Open/Closed task filtering architecture
- Centralized exception handling
- Standard API response format
- Factories and seed-ready structure
- Postman Collection and environment
- Comprehensive Feature Tests
- Animated API landing page
- Custom animated 404 page

---

## Technical Stack

| Technology | Purpose |
|---|---|
| PHP 8.2+ | Runtime |
| Laravel 11+ | Application framework |
| Laravel Sanctum | API token authentication |
| MySQL | Main application database |
| SQLite In-Memory | Automated testing database |
| Laravel Queue | Background email processing |
| Laravel Scheduler | Periodic command execution |
| Laravel Notifications | Email notifications |
| PHPUnit | Automated testing |
| Mailtrap | Local email testing |

---

## Architecture

The project follows a layered, use-case-oriented architecture:

```text
HTTP Request
    ↓
Route
    ↓
Form Request Validation
    ↓
Controller
    ↓
Authorization Policy
    ↓
Use-Case Service / Query Service
    ↓
Eloquent Model and Relationships
    ↓
API Resource
    ↓
Standard JSON Response
```

### Main Architectural Principles

- Controllers remain thin.
- Form Requests own validation rules.
- Policies own authorization decisions.
- Each write use case has a dedicated service.
- Read operations use focused Query Services.
- API Resources control response serialization.
- Business operations do not depend on HTTP response formatting.
- Task filters are independent implementations registered through the service container.
- Queue commands only discover eligible tasks and dispatch jobs.
- Jobs revalidate task eligibility before sending notifications.

### Use-Case Service Examples

```text
RegisterUserService
LoginUserService
LogoutUserService
CreateProjectService
UpdateProjectService
DeleteProjectService
ProjectQueryService
CreateTaskService
UpdateTaskService
DeleteTaskService
TaskQueryService
GetDashboardStatisticsService
DispatchTaskDueReminderJobsService
DispatchOverdueTaskNotificationJobsService
```

---

## Requirements

Before installation, make sure the following are available:

- PHP 8.2 or later
- Composer
- MySQL 8 or compatible database
- Required PHP extensions:
    - OpenSSL
    - PDO
    - PDO MySQL
    - PDO SQLite for tests
    - Mbstring
    - Tokenizer
    - XML
    - Ctype
    - JSON
    - Fileinfo
- Git

To verify the PHP version:

```bash
php -v
```

To verify enabled SQLite extensions on Windows:

```powershell
php -m | findstr /I "sqlite"
```

Expected output:

```text
pdo_sqlite
sqlite3
```

---

## Installation

### 1. Clone the repository

```bash
git clone <repository-url>
cd <repository-directory>
```

### 2. Install dependencies

```bash
composer install
```

### 3. Create the environment file

On Windows:

```powershell
copy .env.example .env
```

On Linux or macOS:

```bash
cp .env.example .env
```

### 4. Generate the application key

```bash
php artisan key:generate
```

### 5. Configure the database

Update the database values inside `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_management
DB_USERNAME=root
DB_PASSWORD=
```

Create the configured database before running migrations.

### 6. Run migrations

```bash
php artisan migrate
```

### 7. Seed sample data

When the project's sample seeders are configured, run:

```bash
php artisan db:seed
```

Or rebuild the database and execute the configured seeders in one command:

```bash
php artisan migrate:fresh --seed
```

### 8. Clear cached configuration

```bash
php artisan optimize:clear
```

---

## Environment Configuration

A typical local `.env` configuration:

```env
APP_NAME="Task Management API"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_management
DB_USERNAME=root
DB_PASSWORD=

CACHE_STORE=database
QUEUE_CONNECTION=database
SESSION_DRIVER=database

MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

Set the application timezone in `config/app.php` when the deployment requires a timezone other than UTC.

Do not commit real credentials or secrets to Git.

After changing `.env`, run:

```bash
php artisan optimize:clear
```

---

## Running the Application

Start the local development server:

```bash
php artisan serve
```

Application URL:

```text
http://127.0.0.1:8000
```

API base URL:

```text
http://127.0.0.1:8000/api/v1
```

The root URL displays an animated API landing page.

Unknown browser routes display a custom animated 404 page, while unknown API routes continue to return JSON errors.

---

## Queue and Scheduler

Task reminder and overdue email delivery use queued jobs.

### Start the queue worker

```bash
php artisan queue:work --tries=3
```

For local testing with existing jobs only:

```bash
php artisan queue:work --stop-when-empty --tries=3
```

### Start the local scheduler

```bash
php artisan schedule:work
```

### Scheduled commands

```text
tasks:dispatch-due-reminders
tasks:dispatch-overdue-notifications
```

Run them manually:

```bash
php artisan tasks:dispatch-due-reminders
php artisan tasks:dispatch-overdue-notifications
```

View registered schedules:

```bash
php artisan schedule:list
```

### Production cron entry

Laravel requires one cron entry that runs every minute:

```cron
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

A persistent queue worker should be managed by Supervisor, systemd, or another process manager in production.

---

## Authentication

Protected endpoints require a Sanctum Bearer token.

Include these headers:

```http
Accept: application/json
Authorization: Bearer YOUR_ACCESS_TOKEN
```

### Register example

```bash
curl --request POST \
  --url http://127.0.0.1:8000/api/v1/auth/register \
  --header 'Accept: application/json' \
  --header 'Content-Type: application/json' \
  --data '{
    "name": "Motaz Zakria",
    "email": "motaz@example.com",
    "phone": "+966501234567",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

### Login example

```bash
curl --request POST \
  --url http://127.0.0.1:8000/api/v1/auth/login \
  --header 'Accept: application/json' \
  --header 'Content-Type: application/json' \
  --data '{
    "email": "motaz@example.com",
    "password": "password123"
  }'
```

### Successful authentication response

```json
{
  "success": true,
  "message": "Logged in successfully.",
  "data": {
    "user": {
      "id": 1,
      "name": "Motaz Zakria",
      "email": "motaz@example.com",
      "phone": "+966501234567",
      "type": "user"
    },
    "token": "1|sanctum-token-value"
  }
}
```

---

## API Endpoints

Base URL:

```text
/api/v1
```

### Authentication Endpoints

| Method | Endpoint | Authentication | Description |
|---|---|---:|---|
| POST | `/auth/register` | No | Register a new user |
| POST | `/auth/login` | No | Authenticate and create a token |
| POST | `/auth/logout` | Yes | Delete the current access token |
| GET | `/auth/me` | Yes | Return the authenticated user |

### Project Endpoints

| Method | Endpoint | Authentication | Description |
|---|---|---:|---|
| GET | `/projects` | Yes | List the authenticated user's projects |
| POST | `/projects` | Yes | Create a project |
| GET | `/projects/{project}` | Yes | View an owned project |
| PUT/PATCH | `/projects/{project}` | Yes | Update an owned project |
| DELETE | `/projects/{project}` | Yes | Soft delete an owned project |

### Task Endpoints

| Method | Endpoint | Authentication | Description |
|---|---|---:|---|
| GET | `/projects/{project}/tasks` | Yes | List tasks inside an owned project |
| POST | `/projects/{project}/tasks` | Yes | Create a task inside an owned project |
| GET | `/projects/{project}/tasks/{task}` | Yes | View a task through its project |
| PUT/PATCH | `/projects/{project}/tasks/{task}` | Yes | Update a task |
| DELETE | `/projects/{project}/tasks/{task}` | Yes | Soft delete a task |

### Dashboard Endpoints

| Method | Endpoint | Authentication | Description |
|---|---|---:|---|
| GET | `/dashboard` | Yes | Return statistics for the authenticated user |
| GET | `/admin/dashboard` | Admin | Return global application statistics |

The admin dashboard is an extra endpoint and does not replace the required per-user dashboard.

---

## Filtering, Search, and Pagination

Task listing supports the following query parameters:

| Parameter | Allowed Values | Description |
|---|---|---|
| `status` | `todo`, `in_progress`, `done` | Filter tasks by status |
| `priority` | `low`, `medium`, `high` | Filter tasks by priority |
| `search` | Any string | Search inside task titles |
| `page` | Positive integer | Requested page |
| `per_page` | Positive integer | Items per page |

### Filter by status

```http
GET /api/v1/projects/1/tasks?status=in_progress
```

### Filter by priority

```http
GET /api/v1/projects/1/tasks?priority=high
```

### Search by title

```http
GET /api/v1/projects/1/tasks?search=authentication
```

### Combine filters

```http
GET /api/v1/projects/1/tasks?status=in_progress&priority=high&search=authentication&page=1&per_page=15
```

Filters are implemented as separate classes following the Open/Closed Principle. Adding a new filter does not require modifying `TaskQueryService`.

---

## API Response Format

### Successful response

```json
{
  "success": true,
  "message": "Project created successfully.",
  "data": {
    "id": 1,
    "name": "Task Management API",
    "description": "Laravel technical assessment.",
    "status": "active"
  }
}
```

### Validation error response

```json
{
  "success": false,
  "message": "The name field is required.",
  "errors": {
    "name": [
      "The name field is required."
    ]
  }
}
```

### Authentication error response

```json
{
  "success": false,
  "message": "Unauthenticated."
}
```

### Authorization error response

```json
{
  "success": false,
  "message": "This action is unauthorized."
}
```

### Not found response

```json
{
  "success": false,
  "message": "Resource not found."
}
```

### Paginated response

```json
{
  "data": [],
  "links": {
    "first": "http://127.0.0.1:8000/api/v1/projects/1/tasks?page=1",
    "last": "http://127.0.0.1:8000/api/v1/projects/1/tasks?page=1",
    "prev": null,
    "next": null
  },
  "meta": {
    "current_page": 1,
    "from": null,
    "last_page": 1,
    "per_page": 15,
    "to": null,
    "total": 0
  },
  "success": true,
  "message": "Tasks retrieved successfully."
}
```

### HTTP status codes

| Status | Meaning |
|---:|---|
| 200 | Request completed successfully |
| 201 | Resource created successfully |
| 204 | Resource deleted successfully with no response body |
| 401 | Authentication is required or credentials are invalid |
| 403 | Authenticated user is not authorized |
| 404 | Endpoint or resource not found |
| 422 | Validation failed |
| 500 | Unexpected server error |

---

## Dashboard Statistics

The user dashboard only includes projects and tasks owned by the authenticated user.

| Metric | Definition |
|---|---|
| `total_projects` | Number of non-deleted owned projects |
| `active_projects` | Owned projects with status `active` |
| `total_tasks` | Number of non-deleted tasks in owned projects |
| `completed_tasks` | Tasks with status `done` |
| `pending_tasks` | Tasks with status `todo` or `in_progress` |
| `overdue_tasks` | Incomplete tasks whose `due_date` has passed |

Soft-deleted projects and tasks are excluded by default through Eloquent global scopes.

---

## Email Notifications

Two task email workflows are available.

### Due reminder

A reminder is sent when all of the following conditions are true:

- Task status is not `done`.
- Task due date is in the future.
- Task due date is within the next 24 hours.
- `reminder_notified_at` is `NULL`.
- The related project and user still exist.

After successful delivery, `reminder_notified_at` is updated.

### Overdue notification

An overdue email is sent when all of the following conditions are true:

- Task status is not `done`.
- Task due date has passed.
- `overdue_notified_at` is `NULL`.
- The related project and user still exist.

After successful delivery, `overdue_notified_at` is updated.

### Reliability controls

- Commands run every 15 minutes.
- Commands use `withoutOverlapping`.
- Jobs implement unique queue locking.
- Jobs retry failed delivery attempts.
- Notification timestamps are updated only after successful sending.
- Each job reloads and revalidates the task before sending.
- Changing a task due date resets both notification timestamps.

---

## Authorization and Security

- Sanctum protects private API routes.
- Projects are always scoped to the authenticated user.
- Users cannot view, update, or delete another user's projects.
- Users cannot create tasks inside another user's project.
- Nested scoped bindings prevent accessing a task through an unrelated project.
- Policies enforce ownership rules.
- Passwords are hashed before storage.
- Password values are never returned by API Resources.
- Personal access tokens are deleted on logout.
- Validation and exception responses do not expose application internals.
- Sensitive environment values must remain outside source control.

---

## Soft Deletes

The following models use soft deletes:

- Users
- Projects
- Tasks

Deleting a project also soft deletes its related tasks through the project deletion use case.

Soft-deleted records are excluded from normal queries and dashboard statistics.

---

## Testing

The project includes Feature Tests covering the main API workflows.

Current verified result:

```text
37 tests passed
181 assertions
0 failures
```

### Covered areas

- User registration
- Registration validation
- Duplicate email prevention
- Login
- Invalid credentials
- Guest authorization
- Logout and token deletion
- Project CRUD
- Project ownership
- Project soft deletion
- Task CRUD
- Task ownership
- Scoped route binding
- Task status filtering
- Task priority filtering
- Task title search
- Pagination
- Due-date timestamp reset
- User dashboard statistics
- Admin authorization
- Notification commands
- Notification job dispatching
- Reminder email behavior
- Overdue email behavior
- Completed task exclusion
- Duplicate notification prevention

### Test database

The test suite uses SQLite in-memory configuration inside `phpunit.xml`:

```xml
<env name="DB_CONNECTION" value="sqlite"/>
<env name="DB_DATABASE" value=":memory:"/>
<env name="CACHE_STORE" value="array"/>
<env name="MAIL_MAILER" value="array"/>
<env name="QUEUE_CONNECTION" value="sync"/>
<env name="SESSION_DRIVER" value="array"/>
```

### Run all tests

```bash
php artisan test
```

### Run Feature Tests only

```bash
php artisan test --testsuite=Feature
```

### Stop on first failure

```bash
php artisan test --testsuite=Feature --stop-on-failure
```

### Run one test file

```bash
php artisan test tests/Feature/Task/TaskApiTest.php
```

### Run one test method

```bash
php artisan test --filter=test_user_can_filter_tasks_by_status_priority_and_title
```

---

## Postman

The repository should include:

```text
docs/postman/task_management_api.postman_collection.json
docs/postman/task_management_local.postman_environment.json
```

The Postman setup supports:

- Automatic token storage after register or login
- Automatic project ID storage
- Automatic task ID storage
- Automatic token removal after logout
- Query parameter examples
- Request descriptions
- Response examples

### Suggested import steps

1. Open Postman.
2. Import the collection JSON file.
3. Import the local environment JSON file.
4. Select the imported environment.
5. Run Register or Login.
6. Continue with authenticated requests.

Default environment values:

```text
base_url = http://127.0.0.1:8000/api/v1
token =
project_id =
task_id =
```

---

## Code Quality

### Format the code

```bash
./vendor/bin/pint
```

On Windows PowerShell:

```powershell
vendor\bin\pint
```

### Recommended final checks

```bash
php artisan optimize:clear
php artisan route:list
php artisan schedule:list
php artisan test --testsuite=Feature
./vendor/bin/pint --test
```

---

## Project Structure

```text
app/
├── Console/Commands/Task/
├── Contracts/Task/
├── Enums/
├── Http/
│   ├── Controllers/Api/V1/
│   ├── Middleware/
│   ├── Requests/
│   └── Resources/
├── Jobs/Task/
├── Models/
├── Notifications/Task/
├── Policies/
├── Providers/
├── QueryFilters/Task/
├── Services/
│   ├── Auth/
│   ├── Dashboard/
│   ├── Project/
│   └── Task/
└── Traits/

database/
├── factories/
├── migrations/
└── seeders/

resources/views/
├── errors/404.blade.php
└── landing.blade.php

routes/
├── api.php
├── console.php
└── web.php

tests/
├── Concerns/
├── Feature/
│   ├── Auth/
│   ├── Dashboard/
│   ├── Notification/
│   ├── Project/
│   └── Task/
└── Unit/
```

---

## Design Decisions

### Use-case-based Service Layer

Each command or business operation is implemented in a focused service instead of one large service class. This follows the Single Responsibility Principle and keeps individual workflows easy to understand and test.

### Query Services

Read operations are grouped into focused query services because their responsibility is retrieving and paginating data, not performing state changes.

### Open/Closed Task Filters

Each task filter implements a common contract. The service container composes all filter implementations. Adding a new filter requires creating and registering a new filter class without changing the main task query service.

### Repository Pattern

The Repository Pattern was intentionally not added.

The current Service Layer and Query Services already isolate controllers from complex application logic while Eloquent remains the only data source. Adding repositories that only proxy Eloquent methods would introduce unnecessary boilerplate without providing meaningful abstraction.

A repository layer would become justified if the application needed multiple data sources, an ORM-independent domain layer, or interchangeable persistence implementations.

### Pending task definition

A pending task is defined as a task whose status is either:

```text
todo
in_progress
```

This definition is used consistently by dashboard statistics.

### Notification state

Separate timestamps are used for reminder and overdue notifications:

```text
reminder_notified_at
overdue_notified_at
```

This makes each workflow idempotent and independently traceable.

---

## Production Deployment Notes

Before production deployment:

- Set `APP_ENV=production`.
- Set `APP_DEBUG=false`.
- Configure a production database.
- Configure a reliable mail provider.
- Configure a persistent cache driver.
- Run migrations using `php artisan migrate --force`.
- Cache application configuration and routes.
- Run the Scheduler through cron.
- Run Queue Workers through Supervisor or systemd.
- Configure HTTPS.
- Protect environment files and secrets.
- Configure log rotation and monitoring.
- Use a shared cache when running multiple application servers.

Recommended optimization commands:

```bash
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Restart Queue Workers after deployment:

```bash
php artisan queue:restart
```

---

## Troubleshooting

### SQLite driver is missing during tests

Error:

```text
could not find driver
Connection: sqlite
```

Enable these extensions in the `php.ini` used by PHP CLI:

```ini
extension=pdo_sqlite
extension=sqlite3
```

Then restart the terminal and verify:

```powershell
php -m | findstr /I "sqlite"
```

### Configuration changes are ignored

```bash
php artisan optimize:clear
```

### Queued emails are not sent

Make sure the worker is running:

```bash
php artisan queue:work --tries=3
```

Check failed jobs:

```bash
php artisan queue:failed
```

Retry failed jobs:

```bash
php artisan queue:retry all
```

### Scheduled commands are not running locally

```bash
php artisan schedule:work
```

### Mail STARTTLS or certificate error

Verify the SMTP host, port, encryption type, credentials, local certificate configuration, and the `php.ini` loaded by the PHP CLI process.

### API returns HTML instead of JSON

Send this header:

```http
Accept: application/json
```

---

## Final Verification

Before submitting the project:

```bash
composer install
php artisan optimize:clear
php artisan migrate:fresh --seed
php artisan route:list
php artisan schedule:list
php artisan test --testsuite=Feature
./vendor/bin/pint --test
```

Expected automated test result:

```text
37 tests passed
181 assertions
0 failures
```

---

## License

This project was created as a Laravel Mid-Level Technical Assessment.


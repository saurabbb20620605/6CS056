# Training Institute Management System — Workshop 5

A full-stack Laravel MVC web application for **6CS056 Advanced Full Stack Development**. It upgrades the session-authenticated, role-based system from Workshop 4 with asynchronous **Fetch API** live search, **350ms input debouncing**, **`AbortController`** request cancellation, and **server-side pagination**.

---

## Key Features (Workshop 5)

- **Layout CSRF Meta Token (`resources/views/components/layouts/app.blade.php`):** Added `<meta name="csrf-token" content="{{ csrf_token() }}">` in `<head>` so dynamic Fetch rows attach valid CSRF tokens to `DELETE` forms without `419 Page Expired` errors.
- **Route Ordering (`routes/web.php`):** Registered `GET /courses/search` (`courses.search`) and `GET /students/data` (`students.data`) above `Route::resource(...)` inside the `auth` middleware group so static endpoints match before wildcard parameters.
- **Role-Scoped Course Live Search (`CourseController::search`):** Added `GET /courses/search?search=...` returning filtered courses as JSON with Workshop 4 RBAC:
  - **Admin (`role === 'admin'`):** Searches all courses with eager-loaded owner details (`with('user')`) and displays creator badges.
  - **Standard User (`role === 'user'`):** Searches only courses owned by the logged-in user (`Auth::id()`).
- **Debounced Course Search & `AbortController` (`resources/views/course/list.blade.php`):** Replaced full-page reloads with a Fetch API client using a **350ms `setTimeout` debounce** on `#course-search` and a fresh `AbortController` per request to cancel outdated requests.
- **Decoupled Student View & Paginated JSON API (`StudentController::index` & `data`):**
  - `StudentController::index()` returns only the `student.list` Blade shell with zero database queries.
  - `StudentController::data()` (`GET /students/data?page=...&search=...`) uses `skip()` and `take()` (**10 records per page**), case-insensitive name/email filtering, and `current_page` / `last_page` metadata.
- **Dynamic Student UI (`resources/views/student/list.blade.php`):** Loads Page 1 on `DOMContentLoaded`, updates table rows and `Previous` / `Next` buttons dynamically, resets to Page 1 when searching, and handles `AbortError` and HTTP errors gracefully.

---

## JSON API Endpoints

| Method | Endpoint | Route Name | Middleware | Query Parameters | JSON Response Structure |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `GET` | `/courses/search` | `courses.search` | `auth` | `search` (optional) | `{ "courses": [...], "is_admin": boolean }` |
| `GET` | `/students/data` | `students.data` | `auth` | `page` (default `1`), `search` (optional) | `{ "students": [...], "current_page": int, "last_page": int }` |

---

## Setup & Installation

1. **Clone the repository and switch to the `Workshop5` branch:**
   ```bash
   git clone https://github.com/saurabbb20620605/6CS056.git
   cd 6CS056/6CS056-Workshop
   git checkout Workshop5
   ```

2. **Install dependencies and configure `.env`:**
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```
   *(Set `DB_CONNECTION`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env` for your local database.)*

3. **Run migrations and seeders:**
   ```bash
   php artisan migrate --seed
   ```
   *(Seeds the default admin account and student records for pagination testing.)*

4. **Start the server:**
   ```bash
   php artisan serve
   ```
   Open `http://127.0.0.1:8000` in your browser.

---

## Seeded Administrator Credentials

| Role | Name | Email | Password |
| :--- | :--- | :--- | :--- |
| `admin` | Admin | `admin@example.com` | `Admin@123` |

*(Accounts created via `/register` are assigned the `user` role by default.)*

---

## Project Structure Highlights

- `app/Http/Controllers/CourseController.php` — Role-scoped `search()` JSON endpoint and Gate-protected course CRUD.
- `app/Http/Controllers/StudentController.php` — Decoupled `index()` Blade loader and server-side paginated `data()` JSON API (`skip` / `take`).
- `app/Http/Controllers/AuthController.php` — Session-based registration, login, and logout handlers.
- `app/Providers/AppServiceProvider.php` — `manage-course` Gate enforcing ownership and admin access rules.
- `resources/views/components/layouts/app.blade.php` — Shared layout with `<meta name="csrf-token">` for dynamic Fetch forms.
- `resources/views/course/list.blade.php` — Debounced Fetch live search with `AbortController`, owner badges, and dynamic delete forms.
- `resources/views/student/list.blade.php` — Async student loader, debounced search reset to Page 1, and `Previous` / `Next` pagination controls.
- `routes/web.php` — Static `courses.search` and `students.data` routes registered before resource routes under `auth` middleware.

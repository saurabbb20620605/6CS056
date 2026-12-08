# Training Institute Management System — Workshop 5

A Laravel web application built for **6CS056 Advanced Full Stack Development**, extending the session-authenticated, role-based system from Workshop 4 with asynchronous **Fetch API** live search, **350ms input debouncing**, **`AbortController`** request cancellation, and **server-side pagination**.

---

## Features Implemented (Workshop 5)

- **Layout CSRF Meta Token (`app.blade.php`):**
  - Added `<meta name="csrf-token" content="{{ csrf_token() }}">` to the main layout `<head>` so dynamically rendered Fetch rows attach valid CSRF tokens to `DELETE` action forms without triggering `419 Page Expired` errors.
- **Static JSON Route Ordering (`routes/web.php`):**
  - Registered `GET /courses/search` (`courses.search`) and `GET /students/data` (`students.data`) **above** `Route::resource(...)` inside the `auth` middleware group so Laravel resolves static JSON endpoints prior to wildcard `{course}` and `{student}` route parameters.
- **Role-Scoped Course Live Search (`CourseController::search`):**
  - Implemented a JSON search endpoint (`GET /courses/search?search=...`) that filters courses by course name while preserving Workshop 4 RBAC.
  - Administrators (`role === 'admin'`) search across all courses with eager-loaded owner details (`with('user')`), whereas regular users (`role === 'user'`) search strictly within courses they created.
- **Debounced Course Fetch Client & `AbortController` (`course/list.blade.php`):**
  - Replaced full-page search reloads with an asynchronous Fetch API client using a **350ms `setTimeout` debounce** on `#course-search`.
  - Instantiated a fresh `AbortController` prior to every Fetch request to cancel superseded in-flight HTTP calls cleanly and eliminate out-of-order race conditions.
- **Decoupled Student View & Server-Side Paginated JSON API (`StudentController::index` & `data`):**
  - Simplified `StudentController::index()` to return only the `student.list` Blade shell with zero database queries.
  - Implemented `StudentController::data()` (`GET /students/data?page=...&search=...`) using server-side `skip()` and `take()` (10 records per page), name/email filtering, and `current_page` / `last_page` boundary metadata.
- **Dynamic Student Pagination & Search UI (`student/list.blade.php`):**
  - Fetches Page 1 asynchronously on `DOMContentLoaded` and renders rows, action buttons, and pagination states dynamically without page reloads.
  - Updates `Previous` and `Next` button disabled states at page boundaries, resets pagination to Page 1 whenever search input changes, and handles `AbortError` and HTTP failures gracefully.

---

## Setup & Installation

1. **Switch to the `Workshop5` branch:**
   ```bash
   git checkout Workshop5

Install dependencies & configure environment:

Bash
composer install
cp .env.example .env
php artisan key:generate
(Update DB_DATABASE, DB_USERNAME, and DB_PASSWORD in .env to match your local MySQL configuration.)

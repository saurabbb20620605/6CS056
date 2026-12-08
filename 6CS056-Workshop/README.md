cat << 'EOF' > README.md
# Training Institute Management System — Workshop 5

A Laravel web application built for **6CS056 Advanced Full Stack Development**, extending the session-authenticated, role-based system from Workshop 4 with asynchronous **Fetch API** live search, **350ms input debouncing**, **`AbortController`** request cancellation, and **server-side pagination**.

---

## Features Implemented (Workshop 5)

- **CSRF Token Integration (`resources/views/components/layouts/app.blade.php`):**
  - Embedded `<meta name="csrf-token" content="{{ csrf_token() }}">` inside the shared layout `<head>` element.
  - Enables dynamically injected Fetch table rows to attach valid CSRF tokens to `DELETE` action forms without triggering `419 Page Expired` errors.
- **Static JSON Route Registration (`routes/web.php`):**
  - Registered `GET /courses/search` (`courses.search`) and `GET /students/data` (`students.data`) **above** `Route::resource(...)` inside the `auth` middleware group.
  - Prevents Laravel's router from matching static `search` and `data` path segments against wildcard `{course}` and `{student}` resource parameters.
- **Role-Scoped Course Live Search (`CourseController::search`):**
  - Implemented `GET /courses/search?search=...` returning filtered course records as JSON (`{ courses, is_admin }`) while enforcing Workshop 4 RBAC.
  - **Administrators (`role === 'admin'`):** Query across all courses in the database with eager-loaded owner relationships (`with('user')`) and display creator badges (`Created By`).
  - **Regular Users (`role === 'user'`):** Query strictly within courses owned by the authenticated user (`where('user_id', Auth::id())`).
- **Debounced Course Fetch Client & `AbortController` (`resources/views/course/list.blade.php`):**
  - Replaced full-page search form reloads with an asynchronous Fetch API client listening to `input` events on `#course-search`.
  - Applied a **350ms `setTimeout` debounce** to prevent per-keystroke HTTP floods while typing.
  - Instantiated a fresh `AbortController` prior to every Fetch request so superseded in-flight requests are aborted cleanly (`controller.abort()`), eliminating race conditions and stale UI overwrites.
- **Decoupled Student View & Server-Side Paginated JSON API (`StudentController::index` & `data`):**
  - Simplified `StudentController::index()` to return only the `student.list` Blade shell with zero initial database queries.
  - Implemented `StudentController::data()` (`GET /students/data?page=...&search=...`) using server-side `skip(($page - 1) * $perPage)` and `take(10)` pagination, case-insensitive name/email filtering, and `ceil($total / $perPage)` boundary calculation (`current_page`, `last_page`).
- **Dynamic Student Pagination & Search UI (`resources/views/student/list.blade.php`):**
  - Triggers an asynchronous Fetch call for Page 1 on `DOMContentLoaded` and renders table rows, action links, and pagination controls dynamically without page reloads.
  - Updates `Previous` (`current_page <= 1`) and `Next` (`current_page >= last_page`) disabled states at page boundaries.
  - Resets pagination automatically back to Page 1 whenever `#student-search` input changes, and handles `AbortError` alongside HTTP/network errors in `try / catch`.

---

## JSON API Endpoints

| Method | Endpoint | Route Name | Middleware | Query Parameters | JSON Response Payload |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `GET` | `/courses/search` | `courses.search` | `auth` | `search` (optional string) | `{ "courses": [...], "is_admin": boolean }` |
| `GET` | `/students/data` | `students.data` | `auth` | `page` (int, default `1`), `search` (optional string) | `{ "students": [...], "current_page": int, "last_page": int }` |

---

## DevTools Verification & Debugging Workflow

- **Network Tab (`Fetch/XHR` & Throttling):**
  - Verified two-step asynchronous loading on `/students`: `GET /students` (`200`, `document`) delivers the empty table shell, immediately followed by `GET /students/data?page=1` (`200`, `fetch`).
  - Simulated `3G` network throttling to verify that rapid typing aborts superseded in-flight Fetch requests (visible as red `(canceled)` entries in the Network waterfall).
- **Console Tab (Lifecycle Telemetry):**
  - Logged request lifecycle checkpoints (`Aborting previous in-flight request`, `Fetching: ...`, `Response: ...`, and `Request aborted`) to confirm debounce timing, `AbortController` cleanup, and pagination state transitions (`current_page` / `last_page`).
- **Laravel CLI Inspection (`Artisan` & `Tinker`):**
  - Verified route precedence via `php artisan route:list --path=courses` and `php artisan route:list --path=students`.
  - Validated total record counts and `ceil(total / 10)` pagination boundary calculations via `php artisan tinker`.

---

## Setup & Installation

1. **Switch to the `Workshop5` branch:**
   ```bash
   git checkout Workshop5

   
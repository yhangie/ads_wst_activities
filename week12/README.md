# Week 12 — REST & JSON APIs: Building, Consuming, Securing & Shaping

A full-stack PHP (PDO/MySQL) and Vanilla JavaScript (`fetch`) implementation covering **Week 12 · Lesson 1** (building and safely consuming RESTful JSON endpoints) and **Week 12 · Lesson 2** (API key authentication, pagination with parameter clamping, and incremental live polling).

---

## Project Structure

```text
week12/
├── db.php              # Shared PDO MySQL connection (database: week9)
├── app.html            # Frontend consumer (safe DOM rendering, forms, pagination, live polling)
├── README.md           # Documentation & task walkthroughs
└── api/
    ├── guard.php       # Reusable authentication middleware (Lesson 2 · Task 1)
    ├── students.php    # GET all/paginated students + POST create student (Lesson 1 & 2)
    ├── student.php     # GET single student by ?id= (Lesson 1 · Task 1, secured in Lesson 2)
    └── messages.php    # GET incremental messages via ?since= (Lesson 2 · Task 3)
```

---

## Environment & Prerequisites

- **Web Server & PHP:** XAMPP running Apache + PHP 8.2+ over `http://localhost/ads-wst/week12/` (never open via `file://`, which triggers CORS `null`-origin restrictions on `fetch()`).
- **Database:** MySQL/MariaDB running in XAMPP with database `week9` containing:
  - `students` table (`id`, `full_name` / `name`, `email`)
  - `api_keys` table (`id`, `label`, `api_key`, `created_at`)
  - `messages` table (`id`, `body`, `created_at`)

---

## Week 12 · Lesson 1 — Building & Consuming REST & JSON APIs

### Task 1 — A Read API (`api/students.php` & `api/student.php`)
**Goal:** Expose database records over HTTP using proper JSON headers and HTTP status codes.

- **Collection Endpoint (`GET api/students.php`):** Queries all student records from `week9.students`, sets `Content-Type: application/json; charset=utf-8`, and returns a JSON array with HTTP `200 OK`.
- **Single-Resource Endpoint (`GET api/student.php?id=`):**
  - Validates that `id` is a positive integer (`FILTER_VALIDATE_INT`); returns `400 Bad Request` with a JSON error if invalid or omitted.
  - Uses a PDO prepared statement (`WHERE id = :id`) to fetch the matching student.
  - Returns `200 OK` with the student JSON object when found, or `404 Not Found` with `{"error": "Student with ID ... not found."}` (never an HTML page) when missing (e.g., `?id=99999`).

### Task 2 — Consume It Safely (`app.html`)
**Goal:** Fetch API data in the browser, handle loading/failure states gracefully, and prevent Cross-Site Scripting (XSS).

- **Fetch Pattern:** Displays a loading indicator before `fetch()`, checks `if (!res.ok)` to catch HTTP `4xx`/`5xx` JSON errors, and wraps the call in `try / catch` so stopping MySQL displays a friendly error banner instead of a broken UI.
- **XSS Prevention with `textContent`:** All dynamic values (`student.name`, `student.email`) are inserted using `element.textContent` rather than `innerHTML`. Inserting a student named `<b>Test</b>` renders literally as `<b>Test</b>` instead of bold HTML, proving arbitrary tags/scripts cannot execute.

### Task 3 — A Write Endpoint & Failure Modes (`POST api/students.php`)
**Goal:** Accept JSON payloads to create records while defending against malformed input, constraint errors, and error leakage.

- **JSON Ingestion & Validation:** Reads `php://input` with `json_decode(..., true)`. If `name` is empty or missing, immediately responds with `400 Bad Request` and a JSON error message (`{"error": "Name is required."}`).
- **Prepared Statements & `201 Created`:** Inserts validated data using parameterized PDO queries (`:name`, `:email`) and returns HTTP `201 Created` alongside the newly inserted record (`id`, `name`, `email`).
- **Three Deliberate Failure Cases Handled:**
  1. **Missing Name (`400`):** Submitting an empty name returns HTTP `400` with a clean JSON error rather than inserting blank records.
  2. **Duplicate Email (`SQLSTATE 23000`):** Catching `PDOException` when `$e->getCode() === '23000'` translates MySQL's unique constraint violation into HTTP `409 Conflict` with a JSON error instead of an uncaught stack trace.
  3. **PHP Warnings Breaking JSON:** Echoing HTML PHP warnings (`<br /><b>Warning</b>...`) before `json_encode()` corrupts the response body and causes `res.json()` to throw `SyntaxError: Unexpected token '<'`. Setting `ini_set('display_errors', '0')` keeps warnings in Apache's `error.log` so HTTP responses stay valid JSON.
- **Why Prepared Statements Are Mandatory:** Even if your own frontend JavaScript validates inputs, HTTP endpoints are directly reachable by anyone using `curl`, Postman, or browser DevTools. Prepared statements separate SQL structure from user-supplied data at the database driver level, preventing SQL injection from direct API callers.

---

## Week 12 · Lesson 2 — Securing & Shaping Your API

### Task 1 — Lock the Door (`api_keys` & `api/guard.php`)
**Goal:** Require token-based authentication before executing any endpoint logic.

- **Key Generation & Storage:** Generated a cryptographically secure random key (`bin2hex(random_bytes(24))`) and stored it in the `week9.api_keys` table.
- **Reusable Guard (`api/guard.php`):** Included via `require_once __DIR__ . '/guard.php';` at the top of `students.php`, `student.php`, and `messages.php`. It extracts the token from `Authorization: Bearer <token>` (or `X-API-Key`) and compares it using timing-safe `hash_equals()`.
- **Verification Cases:**
  - **No header:** Returns `401 Unauthorized` with `{"error": "Unauthorized: API key required."}` and zero student records.
  - **Wrong key:** Returns `401 Unauthorized` with `{"error": "Unauthorized: Invalid API key."}` and zero student records.
  - **Valid key:** Passes guard execution and returns `200 OK` with JSON data.

### Task 2 — Page It (`?page=` & `?per_page=` on `api/students.php`)
**Goal:** Shape large collections into predictable, bounded pages.

- **Pagination Envelope:** `GET api/students.php?page=1&per_page=10` calculates `OFFSET = (page - 1) * per_page` and returns a structured JSON object containing `data`, `page`, `per_page`, `total`, and `total_pages`.
- **Upper-Bound Clamping:** Requests exceeding 100 items per page (e.g., `?per_page=999999`) are clamped to `100` (`min($perPage, 100)`), protecting the server and database from unbounded memory/query spikes.
- **Deterministic Ordering (`ORDER BY`):** Sorting explicitly by primary key (`ORDER BY id ASC`) guarantees stable page boundaries. Without `ORDER BY`, the database engine makes no ordering guarantee across queries, which can cause rows to shift, repeat across pages, or be skipped when records are inserted or updated.

### Task 3 — Make It Live (`api/messages.php?since=` & Smart Polling)
**Goal:** Stream new database rows efficiently without full-list reloads or wasted background traffic.

- **Incremental Delta Endpoint (`GET api/messages.php?since=<id>`):** Protected by `guard.php`, queries only rows newer than the client's last seen ID (`WHERE id > :since ORDER BY id ASC`), and returns `messages` alongside `newest_id`.
- **Frontend Polling Loop (`app.html`):**
  - **5-Second Interval:** Requests only `api/messages.php?since=${lastMessageId}` every 5 seconds and appends new items safely via `textContent`.
  - **Visibility Awareness:** Checks `document.hidden` and listens to the `visibilitychange` event so polling pauses automatically when the user switches browser tabs and resumes immediately when the tab becomes active again.
  - **Resilient Error Handling:** Wraps each poll tick in `try / catch`—if MySQL is temporarily stopped, the UI displays a non-fatal notice and continues ticking so live updates resume automatically once MySQL restarts.

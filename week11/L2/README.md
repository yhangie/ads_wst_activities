# Week 11–12 · Lesson 2: Web Servers, PHP Runtime & Silent `post_max_size` Failures

Summary of Tasks 1–3 completed in `week11/L2` (`week11-12`) using Windows XAMPP (`Apache/2.4.58`, `PHP 8.2.12`) and PowerShell.

---

## Folder Contents

| File | Purpose |
| :--- | :--- |
| `server-check.php` | Inspects active PHP runtime, loaded `php.ini` path, and upload/request size directives (`post_max_size`, `upload_max_filesize`, `memory_limit`, `max_execution_time`). |
| `add-student.php` | Student record form adapted from Week 8 with a `CONTENT_LENGTH` vs. `post_max_size` (`40M`) guard to catch oversized `POST` requests before field validation runs. |

---

## Task 1 — PHP Runtime & `php.ini` Inspection (`server-check.php`)

* **Objective:** Verify which configuration file Apache's PHP module loads (`C:\xampp2\php\php.ini`) and inspect the active request/upload boundaries governing form submissions.
* **Key Runtime Directives Verified:**
  * `post_max_size`: `40M` (hard ceiling on the entire HTTP `POST` body, including form fields and file uploads)
  * `upload_max_filesize`: `40M` (per-file upload ceiling)
  * `memory_limit`: `512M`
  * `max_execution_time`: `120` seconds

---

## Task 2 — Testing Request Limits & Apache `access.log` Behavior

* **Objective:** Generate a controlled payload exceeding `post_max_size` (`40M`) and observe how Apache and PHP handle the request at the HTTP and application layers.
* **Test Setup:**
  * Created a 45 MB (`47,185,920` bytes) dummy binary file (`big_test_45mb.bin`) via `fsutil file createnew`.
  * Updated the form with `enctype="multipart/form-data"` so the browser transmitted the full 45 MB `POST` payload to `add-student.php`.
* **Key Observation:** Apache accepted the connection and logged an HTTP **`200`** response (`1844` bytes), while PHP silently discarded both `$_POST` and `$_FILES` because `Content-Length` exceeded `40M`.

---

## Task 3 — Making the Silent `post_max_size` Failure Speak (`add-student.php`)

### Before (Silent Failure)
When submitting valid student fields alongside the 45 MB file, PHP emptied `$_POST` before the script executed. As a result, `add-student.php` falsely reported validation errors on fields the user had already filled out:
* `Name is required.`
* `Score is required.`
* `Please select a valid section.`

### Fix Applied
Added a `CONTENT_LENGTH` check at the entry point of the `POST` handler in `add-student.php` so oversized submissions are caught before required-field validation runs:

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $maxBytes = (int) ini_get('post_max_size') * 1024 * 1024;
    if ((int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > $maxBytes) {
        $errors['post_size'] = "Submission too large (" . round($_SERVER['CONTENT_LENGTH'] / 1048576, 1) . " MB). Maximum allowed is " . ini_get('post_max_size') . ".";
    } else {
        // Standard field validation and session insert logic
    }
}
```

### After (Explicit Limit Feedback)
Re-submitting the 45 MB test file produced a clear, accurate error message naming the server limit instead of misleading missing-field errors:
* `Submission too large (45.0 MB). Maximum allowed is 40M.`

### Apache `access.log` Verification
Entries captured from `C:\xampp2\apache\logs\access.log` confirming that Apache returns HTTP `200` (`1844` bytes) even when PHP drops an oversized `POST` payload:

```text
::1 - - [01/Dec/2026:14:46:46 +0800] "POST /ads-wst/week11/L2/add-student.php HTTP/1.1" 200 1844 "http://localhost/ads-wst/week11/L2/add-student.php" "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0"
::1 - - [01/Dec/2026:14:47:49 +0800] "POST /ads-wst/week11/L2/add-student.php HTTP/1.1" 200 1844 "http://localhost/ads-wst/week11/L2/add-student.php" "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0"
```

* **Status Code:** `200`
* **Response Size:** `1844` bytes
* **Cleanup:** Deleted `big_test_45mb.bin` after verification so no 45 MB test binary is committed to the repository.

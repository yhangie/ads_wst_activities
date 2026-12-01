# Week 15 · Lesson 1 — Untrusted Input & Injection

Lab notes and findings for **Web Systems and Technologies** covering SQL injection, server-side validation with an allow-list, and secure file upload handling in PHP and MySQL (PDO).

## Project Structure

```text
C:\xampp2\
├── secure_uploads\                    # Outside document root (unreachable via HTTP URL)
└── htdocs\
    └── ads-wst\
        └── week15\
            └── lesson1\
                ├── assets\
                │   └── style.css      # External stylesheet for forms, alerts, and tables
                ├── includes\
                │   └── db.php         # Shared PDO connection ($pdo)
                ├── search_vuln.php    # Task 1A: String-concatenated SQL (vulnerable)
                ├── search_safe.php    # Task 1B: Prepared statement SQL (patched)
                ├── create.php         # Task 2: Server-side validation + sticky form
                ├── upload.php         # Task 3: Secure upload + finfo + random filename
                └── README.md          # Lab documentation and attack test notes
```

---

## Task 1 — Break the Query, Then Fix It

### What I Did
* Built `search_vuln.php` querying the Week 10 table by concatenating user search input (`$_GET['q']`) directly into the `WHERE` clause using `$pdo->query($sql)`.
* Tested an injection payload (`' OR '1'='1` / `' OR 1=1 -- `) in the search box to confirm all rows were returned instead of only matching titles, and captured **Screenshot 1**.
* Patched the query in `search_safe.php` using `$pdo->prepare()` and bound parameters (`:search`), then re-ran the exact same input to confirm it returned `0` results, capturing **Screenshot 2**.  ### Findings & Architectural Note * **Line at fault:** Concatenating `$q` directly into the SQL string (`WHERE title LIKE '%$q%'`) and executing it via `$pdo->query($sql)`.
* **Why the fix works structurally rather than by filtering:** Prepared statements separate the SQL command structure from untrusted data. The database parses and locks in the query structure during `$pdo->prepare()` before values are bound in `$stmt->execute()`. Because user input is treated strictly as a literal data value rather than executable SQL syntax, quote-breaking payloads like `' OR '1'='1` cannot alter the query logic—without relying on fragile character filtering or blacklists.

---

## Task 2 — A Validation Layer You Can Defend

### What I Did
* Built `create.php` with server-side validation collecting failures into an `$errors` array: * Required fields for title, email, category, and body. * Length limit on the body (maximum 500 characters). * Email format check using `filter_var($email, FILTER_VALIDATE_EMAIL)`.
  * Strict allow-list check on the category dropdown using `in_array($category,$allowedCategories, true)`.
* Preserved submitted values in sticky form inputs when validation failed, and blocked database insertion unless `empty($errors)` was true. * Tested front-end bypasses by disabling JavaScript in browser DevTools and editing a dropdown `<option>` value in the DOM before submitting.  ### Verification Results * Submitting with JavaScript disabled or invalid/empty fields triggered server-side `$errors` messages while keeping typed values in the form.
* Editing a `<select>` option in DevTools to a value outside `$allowedCategories` was caught by the server-side allow-list check, rejected with a clear error message, and wrote nothing to the database.  ---  ## Task 3 — Handle an Upload as Untrusted Input  ### What I Did * Created `upload.php` storing files outside the document root at `C:\xampp2\secure_uploads\` (via `dirname(__DIR__, 4) . '/secure_uploads/'`)[cite: 1]. * Enforced a 2 MB maximum file size limit. * Inspected real file content via `finfo_file()` (`FILEINFO_MIME_TYPE`) against a strict MIME-to-extension allow-list instead of trusting `$_FILES['attachment']['type']`.
* Discarded the user-supplied filename (`$_FILES['attachment']['name']`) and generated a random hex filename (`bin2hex(random_bytes(16)) . '.' . $extension`).

### Attack Tests & What Each Control Prevents
* **Attack A — `.php` file renamed to `shell.jpg`:**
  * **Result:** `finfo_file()` inspected the actual file bytes and detected a PHP/text MIME type rather than an allowed image/PDF type, so the upload was rejected before being saved.
  * **Without this control:** Trusting `$_FILES['attachment']['type']` allows a client to spoof `Content-Type: image/jpeg` and upload PHP code onto the server. * **Attack B — Path traversal filename (`../../index.php`):** * **Result:** Even when paired with a valid image payload, `../../index.php` was ignored and the file was stored inside `C:\xampp2\secure_uploads\` under a randomly generated name (`<32-hex>.<ext>`)[cite: 1]. * **Without server-generated filenames:** Using `$_FILES['attachment']['name']` in the destination path could allow `../` traversal to overwrite application files (such as `index.php`).
  * **Without storing outside the document root:** Saving files inside `htdocs` exposes uploaded files directly via URLs, increasing the risk of stored XSS (e.g., HTML/SVG) or unintended script execution if server configuration slips[cite: 1].
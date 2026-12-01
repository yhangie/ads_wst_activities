# Web Security — Weeks 15–16

This folder contains the completed laboratory work for **Weeks 15–16 (Web Security)**, demonstrating core web application vulnerabilities (Reflected Cross-Site Scripting, insecure credential storage, and Cross-Site Request Forgery) alongside their standard PHP defenses.

---

## Task Explanations

### Task 1 — Break Then Fix XSS (`task1_xss.php`)
* **What was built:** A single-page reflected Cross-Site Scripting (XSS) lab that reads `$_GET['msg']` and toggles between a vulnerable output mode (`?mode=vulnerable`) and a hardened output mode (`?mode=fixed`).
* **How the vulnerability works (Broken state):** When `?msg=<b>hi</b>&mode=vulnerable` is visited, the script echoes `$_GET['msg']` directly into the HTML response with zero encoding. The browser parses `<b>hi</b>` as live HTML markup and renders **hi** in bold, proving that an attacker could inject `<script>` tags or malicious attributes via a crafted URL.
* **How the fix works (Closed state):** Switching to `?mode=fixed` routes the output through `htmlspecialchars(..., ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')`. Special characters (`<`, `>`, `&`, `"`, `'`) are converted into safe HTML entities (`&lt;b&gt;hi&lt;/b&gt;`), forcing the browser to display the tags harmlessly as literal plain text.

### Task 2 — Secure Signup & Login (`signup.php`, `login.php`, `logout.php`)
* **What was built:** A session-authenticated user registration and login system backed by MySQL PDO prepared statements.
* **How password hashing works (`signup.php`):** Instead of storing plaintext passwords or weak hashes (such as MD5 or SHA-1), `signup.php` passes the user's password to `password_hash($password, PASSWORD_DEFAULT)`. PHP automatically generates a unique cryptographic salt per user and stores the resulting bcrypt hash in the `users` table.
* **How login verification and sessions work (`login.php`):**
  * Queries the user record by email using a parameterized `SELECT` statement to prevent SQL injection.
  * Compares the submitted password against the stored hash using `password_verify()`, which extracts the embedded salt and performs a timing-safe verification.
  * Displays a generic error message on invalid credentials so attackers cannot enumerate registered email addresses.
  * On successful login, calls `session_regenerate_id(true)` to issue a fresh session identifier (preventing session fixation), saves the user's ID and username in `$_SESSION`, generates a 256-bit random CSRF token, and redirects to `dashboard.php`.

### Task 3 — Add a CSRF Token (`dashboard.php`)
* **What was built:** An authenticated profile bio update form protected by a per-session Cross-Site Request Forgery (CSRF) token, paired with a second test form that intentionally omits the token.
* **How the defense works:**
  * **Token generation:** When the session starts or logs in, `bin2hex(random_bytes(32))` creates a 64-character cryptographically random token stored in `$_SESSION['csrf_token']`.
  * **Form embedding & validation:** The legitimate bio form includes a hidden `csrf_token` input field populated with the session token. On `POST`, `dashboard.php` checks that the token is present and compares it against `$_SESSION['csrf_token']` using `hash_equals()`, preventing timing side-channel attacks.
  * **Rejection confirmation:** Submitting the legitimate form passes `hash_equals()` and updates the user's bio in MySQL. Submitting the simulated forgery form without `csrf_token` is immediately rejected with HTTP `403 Forbidden`, leaving the database record untouched.
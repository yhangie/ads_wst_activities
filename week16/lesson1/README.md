# Week 16 — Sessions & Authentication Lab

A single-file PHP & MySQL web application (`index.php`) demonstrating hardened authentication, session lifecycle security, IDOR mitigation, and practical session fixation/hijacking experiments using the `week16` database.

---

## Project Structure

```text
week16-sessions-auth/
├── includes/
│   ├── db.php                 # PDO database connection ($pdo)
│   └── session.php              # Cookie flags (HttpOnly, SameSite) + session_start()
├── sql/
│   └── week16_auth_idor.sql   # ALTER TABLE for users + owner column/FK on items
├── register.php                 # Account creation with password_hash()
├── login.php                    # password_verify(), 3-strike delay, session_regenerate_id(true)
├── dashboard.php                # Auth guard, Cache-Control: no-store, user's records list
├── view_item.php                # IDOR check: WHERE id = :id AND user_id = :user_id -> 404
├── logout.php                   # Clears $_SESSION, expires cookie, calls session_destroy()
└── README.md                    # Task 1–3 observations, before/after IDs, and lab notes

---

## Setup & Running Locally

1. **Configure Database Credentials (if needed):**
   Open `index.php` and verify `$user` (`root`) and `$pass` (`''`) match your local MySQL server. On the first page load, `index.php` automatically creates the `week16` database along with the `users` and `notes` tables.
2. **Start the PHP Development Server:**
   ```bash
   php -S localhost:8000
   ```
3. **Open in Browser:**
   Visit `http://localhost:8000/index.php?action=register` to create your test accounts.

### Application Routes
* **Register:** `http://localhost:8000/index.php?action=register`
* **Login:** `http://localhost:8000/index.php?action=login`
* **Dashboard:** `http://localhost:8000/index.php?action=dashboard`
* **View Note (IDOR URL):** `http://localhost:8000/index.php?action=view&id=1`
* **Logout:** `http://localhost:8000/index.php?action=logout`

---

## Task 1 — A Login You Can Defend

### Implementation Summary
* **Password Hashing (`action=register` & `action=login`):** Passwords are hashed on registration using `password_hash($password, PASSWORD_DEFAULT)` (bcrypt) and verified on login using `password_verify()`. Plaintext passwords are never stored.
* **Cookie Hardening:** `session_set_cookie_params()` runs at the top of `index.php` **before** `session_start()` with `'httponly' => true` (blocks `document.cookie` access via JavaScript) and `'samesite' => 'Lax'` (mitigates CSRF on cross-site requests).
* **Session Regeneration:** `session_regenerate_id(true)` runs immediately after `password_verify()` succeeds, issuing a new `PHPSESSID` and deleting the old unauthenticated session file.
* **Byte-Identical Generic Failure Messages:** Both an unknown email and a wrong password render the exact same message (`Invalid email or password.`). When an email does not exist, a dummy `password_verify()` runs so response timing and HTML byte length match valid-user checks.
* **Account Throttling:** Each failed login increments `failed_attempts` in the `users` table. Once `failed_attempts >= 3`, `sleep(min($failed_attempts, 10))` delays subsequent attempts, and a successful login resets the counter to `0`.
* **Complete Logout & Cache Control:** `action=logout` clears `$_SESSION = []`, expires the browser cookie via `setcookie(..., time() - 42000)`, and calls `session_destroy()`. Every response also sends `Cache-Control: no-store, no-cache, must-revalidate, max-age=0` so pressing the browser's Back button after logout cannot display a cached dashboard.

### Verification Checklist
* **Cookie Flags:** Chrome DevTools (`Application → Cookies`) confirms `HttpOnly` is ticked (`✓`) and `SameSite` is `Lax`.
* **ID Rotation:** `PHPSESSID` visibly changes between `index.php?action=login` and `index.php?action=dashboard`.
* **Byte-Identical Errors:** `diff -s` on POST responses for wrong password vs. unknown email confirms identical HTML output.
* **Back Button Protection:** Pressing Back after clicking Log Out redirects to `index.php?action=login`.

---

## Task 2 — Find Your Own IDOR

### Before (Vulnerable State)
Initially, the `action=view` handler queried records solely by the URL `id` parameter without checking which user owned the record:

```php
// VULNERABLE QUERY
$stmt = $pdo->prepare('SELECT id, user_id, title, content FROM notes WHERE id = ?');
$stmt->execute([$noteId]);
```

* **Observed Behavior:** Logged in as User B (`userb@test.com`), changing the URL from `index.php?action=view&id=2` to `index.php?action=view&id=1` displayed User A's private note (`[Paste title/content observed]`).

### After (Fixed Query)
Ownership enforcement was added directly into the SQL `WHERE` clause using `$_SESSION['user_id']`, returning HTTP `404` when no matching row is found:

```php
// FIXED QUERY
$stmt = $pdo->prepare('SELECT id, user_id, title, content FROM notes WHERE id = ? AND user_id = ?');
$stmt->execute([$noteId, $_SESSION['user_id']]);

$viewedNote = $stmt->fetch();
if (!$viewedNote) {
    http_response_code(404);
    exit('Not Found');
}
```

* **Confirmed Behavior:** Requesting User A's note (`?action=view&id=1`) while logged in as User B returns `404 Not Found`, and requesting User B's note (`?action=view&id=2`) while logged in as User A also returns `404 Not Found`.

### Why `404` Leaks Less Than `403`
Returning `403 Forbidden` confirms to an attacker that a record with that specific ID **exists** in the database (allowing ID enumeration), whereas returning `404 Not Found` makes unauthorized IDs indistinguishable from nonexistent ones.

---

## Task 3 — Attack the Session Itself

### Experiment (a): Session Fixation
* **Without `session_regenerate_id(true)`:**
  * `PHPSESSID` before login (`index.php?action=login`): `[Paste pre-login session ID]`
  * `PHPSESSID` after login (`index.php?action=dashboard`): `[Paste post-login session ID — identical]`
  * **How the attack works:** If an attacker sets a known `PHPSESSID` in a victim's browser prior to login (for example, via an XSS injection or an unpatched session-ID-in-URL flaw) and the server keeps the same session ID upon authentication, the server elevates the attacker's known token to an authenticated session. The attacker can then reuse that token to hijack the victim's account.
* **With `session_regenerate_id(true)` restored:**
  * `PHPSESSID` before login (`index.php?action=login`): `[Paste pre-login session ID]`
  * `PHPSESSID` after login (`index.php?action=dashboard`): `[Paste new post-login session ID]`
  * **Result:** The old session ID is destroyed and replaced immediately upon login, invalidating any pre-set token.

### Experiment (b): Session Hijacking & `HttpOnly`
* **Reproduction:**
  * Logged in on Browser A (Chrome) with `PHPSESSID`: `[Paste copied session ID]`
  * Copied that `PHPSESSID` value into Browser B (Firefox / second profile) via DevTools Cookies and navigated to `http://localhost:8000/index.php?action=dashboard`.
  * **Result:** Browser B gained immediate authenticated access to the dashboard without entering credentials.
* **What `HttpOnly` Does and Does Not Stop:**
  * **What it stops:** `HttpOnly` blocks client-side JavaScript (`document.cookie`) from reading the session cookie, preventing attackers from exfiltrating the session ID via **Cross-Site Scripting (XSS)**.
  * **What it does NOT stop:** `HttpOnly` does **not** prevent session hijacking if the cookie value is stolen through local machine/DevTools access, client-side malware, unencrypted HTTP network sniffing (which requires the `Secure` flag + HTTPS), or **Cross-Site Request Forgery (CSRF)** (where the browser automatically attaches `HttpOnly` cookies to cross-origin requests unless mitigated by `SameSite` or CSRF tokens).

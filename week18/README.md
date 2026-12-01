# Week 18 — Fresh-Clone Rehearsal, Portability & Deployment

This `README.md` documents everything built, configured, tested, and verified for Week 18 across local XAMPP (`C:\xampp2\htdocs\week18`) and the live deployment target.

---

## Project Overview

* **Repository:** `https://github.com/yhangie/ads_wst_activities`
* **Working / Test Directory:** `C:\xampp2\htdocs\week18`
* **Core Deliverables:**
  1. **Task 1 — Fresh-Clone Rehearsal:** Clean clone outside the working folder (`fresh-test`), missing-item audit, repository fixes, and second-clone verification.
  2. **Task 2 — Portability & Debug Toggle:** `config.example.php` / `config.php` separation, `__DIR__` and `BASE_URL` usage, lowercase filenames, structure-only `schema.sql`, single `DEBUG_MODE` flag, and `git grep` audit.
  3. **Task 3 — Dual-Track Deployment & Diff:** Committed `DEPLOY.md`, Track A (local `htdocs` + dedicated DB), Track B (live host + `config.php` above document root + HTTPS + `schema.sql` deleted + mobile smoke tests + `display_errors` log proof), and the Track A vs. Track B difference report starting with `.htaccess`.

---

## Task 1 — Fresh-Clone Rehearsal

### Setup & Rehearsal Steps
1. Cloned the repository into a separate directory (`C:\xampp2\htdocs\week18\fresh-test`) using only committed files.
2. Created `config.php` from `config.example.php` and initialized a clean local test database.
3. Opened the project in Chrome with DevTools (`Console` and `Network` tabs) to log every failure.

### What Was Missing or Broken on First Clone
Record every discrepancy found when running the fresh clone using only committed files plus `config.php`:

1. **[Missing item #1 — e.g., Uncommitted upload/asset directory or `.gitkeep`]:** `[Describe what failed and how it was fixed in the repo.]`
2. **[Missing item #2 — e.g., Missing `schema.sql` or required seed/admin record]:** `[Describe what failed and how it was fixed in the repo.]`
3. **[Missing item #3 — e.g., Hard-coded folder name or `localhost` URL]:** `[Describe what failed and how it was fixed in the repo.]`
4. **[Missing item #4 — e.g., Filename case mismatch in `require`/`include`]:** `[Describe what failed and how it was fixed in the repo.]`

### Second Fresh-Clone Verification
* Committed all fixes to `main`, deleted `fresh-test`, and cloned into a brand-new folder.
* Created `config.php` from `config.example.php` and imported `schema.sql` into a new database.
* Confirmed all pages, forms, and database queries run with no surprises or console/network errors.

---

## Task 2 — Portability & Single Debug Flag

### Configuration & Environment Isolation
* `config.example.php` defines environment constants (`DEBUG_MODE`, `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, `BASE_URL`).
* `config.php` holds environment-specific credentials and URLs and is ignored by Git via `.gitignore`.
* Server-side filesystem includes use `__DIR__` (e.g., `require_once __DIR__ . '/config.php';`).
* Browser links, redirects, and static assets use `BASE_URL`.
* Filenames and paths were standardized to lowercase and updated in Git (`git mv`).

### Single Debug Flag (`DEBUG_MODE`)
* **`DEBUG_MODE = true`:** Displays errors and warnings on screen (`display_errors = 1`, `display_startup_errors = 1`, `error_reporting(E_ALL)`).
* **`DEBUG_MODE = false`:** Hides errors from the browser (`display_errors = 0`, `display_startup_errors = 0`) and writes them to the PHP error log (`log_errors = 1`).

### Database Schema Export (`--no-data`)
Exported table structures without data rows to `schema.sql`:

```powershell
C:\xampp2\mysql\bin\mysqldump.exe -u root --no-data [your_database_name] > schema.sql
```

### Portability Audit (`git grep`)
Verified that no hard-coded local paths, `localhost/` URLs, or passwords remain in tracked files:

```powershell
git grep -i "C:\\"
git grep -i "localhost/"
git grep -i "password"
```

* **Audit Result:** `[Summarize grep results—e.g., zero C:\ or localhost/ matches in application code; only placeholder/form field references remain.]`

---

## Task 3 — Track A, Track B & Diff

### Deployment Checklist (`DEPLOY.md`)
* `DEPLOY.md` is committed to the repository with every item checked off or explicitly marked `N/A`.

### Track A — Local XAMPP (`htdocs`)
* **Local Path & URL:** `[e.g., C:\xampp2\htdocs\week18\... — http://localhost/...]`
* **Database:** Dedicated local database imported from `schema.sql`.
* **Verification:** Walked through every user journey locally with `DEBUG_MODE = true` and confirmed expected behavior.

### Track B — Live Server (`https://`)
* **Live URL:** `[https://your-live-domain/...]`
* **Config Placement:** `config.php` placed one directory above the live document root (`dirname(__DIR__) . '/config.php'`), inaccessible directly via HTTP/HTTPS.
* **Database & Cleanup:** Created live database, imported `schema.sql`, and deleted `schema.sql` from the live server immediately after import.
* **SSL / HTTPS:** Valid HTTPS certificate issued and active on the live domain.
* **Mobile Smoke Test:** Walked every smoke-test row on a phone browser (`[mobile data / network]`) and verified layout and core functionality.
* **`display_errors` Log Proof (`DEBUG_MODE = false`):**
  * **Browser Result:** `[Describe/quote what appeared on screen when a warning was triggered—nothing leaked.]`
  * **Server Error Log Entry:**
    ```text
    [Paste timestamped warning line from live PHP error_log here]
    ```

### Track A vs. Track B Diff

| Area | Track A (Local XAMPP) | Track B (Live Server) | Why It Differed & How Verified |
| :--- | :--- | :--- | :--- |
| **`.htaccess`** | `[How Apache/XAMPP handled .htaccess]` | `[How live server handled .htaccess]` | `[Explain root cause and state exact verification method—e.g., curl -I or browser Network headers.]` |
| **Config Path** | `[e.g., Inside project folder]` | `[e.g., One level above document root]` | `[Explain security/path reason and verify direct URL access is blocked.]` |
| **Error Display & Logging** | `[e.g., DEBUG_MODE = true on screen]` | `[e.g., DEBUG_MODE = false to error log]` | `[Explain config + php.ini difference and match screen output vs. error_log.]` |
| **Protocol & Host** | `[e.g., http://localhost/...]` | `[e.g., https://...]` | `[TLS certificate & live domain routing; verified on phone browser.]` |
| **Other Differences** | `[e.g., Case sensitivity / DB permissions / file paths]` | `[Live counterpart]` | `[Explain cause and how you confirmed it.]` |

# Week 16 — Sessions, Authentication & Hardening Lab

A PHP and MySQL web application covering **Lesson 1 (Sessions & Authentication)** and **Lesson 2 (Hardening & Headers)**, demonstrating secure login/session lifecycle management, IDOR mitigation, session fixation/hijacking experiments, CSRF exploitation and prevention, strict CSP/security headers without `'unsafe-inline'`, an OWASP Top 10 review, a dependency check, and a secrets audit.

---

## Project Structure

lesson 1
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

lesson 2
week16/lesson2/
├── config.php          # Database credentials stored above the public document root
├── .gitignore          # Excludes config.php from Git tracking
├── attacker/           # Separate origin (`localhost:9000`) for cross-site CSRF testing
│   └── attacker.html   # Auto-submitting cross-origin form targeting change_email
└── public/             # Document root served by PHP (`php -S localhost:8000 -t public`)
    ├── headers.php     # Global security headers include (CSP, X-Frame-Options, nosniff, etc.)
    ├── styles.css      # External stylesheet (eliminates inline styles blocked by CSP)
    ├── index.php       # Login, dashboard, and CSRF-protected email update handler
    └── README.md       # Lesson 2 lab report and audit documentation
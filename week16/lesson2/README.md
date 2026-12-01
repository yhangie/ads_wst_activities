# Week 16 · Lesson 2 — Hardening & Headers

A PHP and MySQL web application demonstrating Cross-Site Request Forgery (CSRF) exploitation and mitigation, strict Content Security Policy (CSP) and security headers without `'unsafe-inline'`, an OWASP Top 10 review, a dependency check, and a secrets audit.

---

## Project Structure

```text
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
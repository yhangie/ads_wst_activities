# Week 11–12: JSON API, Fetch Client & Bearer API Key Guard

This activity builds a JSON REST-style endpoint for `wst_demo.students`, consumes it from a frontend client using `fetch()` and `textContent`, adds `POST` creation (`201 Created`) via prepared statements, and protects endpoints with a Bearer API key check backed by `wst_demo.api_keys`.

## Folder & File Structure

```text
week11-12/
├── README.md
├── db.php              # PDO connection to wst_demo
├── index.html          # Frontend client (GET list, POST form, Bearer key input)
└── api/
    ├── guard.php       # Enforces Authorization: Bearer <key> and returns 401 on failure
    └── students.php    # Handles GET (list students) and POST (insert student -> 201)
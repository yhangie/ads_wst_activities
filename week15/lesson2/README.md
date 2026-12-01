# Week 15 · Lesson 2 — Cross-Site Scripting in Depth

Lab notes, findings, and conceptual explanations for **Web Systems and Technologies** covering Stored XSS mitigation, context-aware output escaping across four HTML/JavaScript destinations, and enforcing a strict Content Security Policy (CSP) without `'unsafe-inline'`.

## Project Structure

```text
         week15\
            ├── lesson1\                 # Shared database connection & base stylesheet
            │   ├── assets\
            │   │   └── style.css
            │   └── includes\
            │       └── db.php
            └── lesson2\                 # Lesson 2: XSS in Depth & CSP
                ├── assets\
                │   ├── style.css        # External stylesheet for forms, alerts, and tables
                │   ├── comments.js      # External JS for comment interactions 
                ├── includes\
                │   ├── csp.php          # Sends strict Content-Security-Policy header (no unsafe-inline)
                ├── comments_vuln.php    # Task 1A: Stored XSS vulnerable listing (no escaping)
                ├── comments_safe.php    # Task 1B: Stored XSS closed with e() helper
                ├── destinations.php     # Task 2: Same value across paragraph, attr, href, <script>
                └── README.md            # Lab documentation and findings
```

---

## Core Concepts Explained

### 1. Stored XSS vs. Reflected XSS
* **Reflected XSS** occurs when malicious input is sent in an immediate request (such as a URL query parameter) and echoed straight back into that single response; an attacker must trick a specific victim into clicking a crafted link.
* **Stored XSS** persists the malicious payload (for example, `<img src=x onerror=alert(1)>`) inside the database. Every visitor who subsequently loads the listing page automatically receives and executes the injected script without needing to click a special link—making stored XSS significantly more severe.

### 2. Why Escaping Depends on Output Context
Different parts of an HTML document are parsed under different rules:
* **HTML Body & Quoted Attributes:** Require HTML entity encoding with `ENT_QUOTES | ENT_SUBSTITUTE` and `'UTF-8'` so `<`, `>`, `"`, `'`, and `&` are treated as literal text rather than markup or attribute delimiters.
* **URL Attributes (`href`):** HTML entity escaping alone does not stop `javascript:` URLs. Safe links require validating the URL scheme against an allow-list (`http`, `https`, or relative paths) before outputting.
* **JavaScript String Literals (`<script>`):** HTML entity escaping is not appropriate inside JavaScript blocks. Serializing data with `json_encode(..., JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)` safely encodes quotes and angle brackets so user values cannot break out of a string literal or close the `</script>` tag.

### 3. Content Security Policy (CSP) as Defense in Depth
A `Content-Security-Policy` HTTP header instructs the browser which origins are allowed to execute scripts, apply styles, or load resources. Disallowing `'unsafe-inline'` blocks inline `<script>` blocks and inline event attributes (`onclick`, `onerror`). However, CSP is a **safety net rather than a substitute for fixing XSS**: it limits damage if an injection flaw slips through, while context-aware output escaping eliminates the vulnerability at its source.

---

## Task 1 — Stored XSS, Demonstrated and Closed

### What I Did
1. Built `comments_vuln.php` to display stored rows from the `comments` table without output escaping.
2. Posted `<img src=x onerror=alert(1)>` as a comment and verified in a separate browser tab/session that the alert executed automatically for every visitor, capturing the browser screenshot and **View Page Source** showing raw `<img src=x onerror=alert(1)>`.
3. Created `comments_safe.php` with a central `e()` helper (`htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')`) applied to every echoed field, then verified the payload rendered as literal text and appeared as `&lt;img src=x onerror=alert(1)&gt;` in **View Page Source**.

### Architectural Note
* **Why stored XSS is more serious than reflected XSS:** Stored XSS saves the payload in the database and runs automatically for every user who visits the affected page, whereas reflected XSS requires persuading each victim to click a specially crafted link.

---

## Task 2 — Four Destinations, Four Escapes

### What I Did
Built `destinations.php` to render a single user-supplied value across four distinct output sinks:
1. Paragraph text (`<p>`)
2. Quoted HTML attribute (`<input value="...">`)
3. Anchor `href` attribute (`<a href="...">`)
4. JavaScript string literal inside a `<script>` block

### Four-Destination Escaping Matrix

| Destination | Attack That Worked (Unescaped / Naïve) | Correct Escape / Treatment | View Source Evidence (Fixed) |
| :--- | :--- | :--- | :--- |
| **Paragraph** | `<img src=x onerror=alert(1)>` | `htmlspecialchars($v, ENT_QUOTES \| ENT_SUBSTITUTE, 'UTF-8')` (`e()`) | `&lt;img src=x onerror=alert(1)&gt;` inside `<p>` |
| **Quoted attribute** | `" onmouseover="alert(1)` | `htmlspecialchars($v, ENT_QUOTES \| ENT_SUBSTITUTE, 'UTF-8')` (`e()`) | `value="&quot; onmouseover=&quot;alert(1)"` |
| **Inside `href`** | `javascript:alert(1)` | Scheme allow-list (`http`, `https`, or relative path) + `e()` | `href="#"` (unsafe scheme blocked) |
| **Inside `<script>` string** | `"; alert(1); //` or `</script><script>alert(1)</script>` | `json_encode($v, JSON_HEX_TAG \| JSON_HEX_AMP \| JSON_HEX_APOS \| JSON_HEX_QUOT)` | `const userValue = "\u0022; alert(1); \/\/";` |

### Key Takeaway
* **Which single escaping call was wrong in more than one place:** Calling `htmlspecialchars($v)` alone (without `ENT_QUOTES` and without destination-specific rules) fails inside single-quoted attributes, does not neutralize `javascript:` URLs inside `href`, and does not safely encode values inside `<script>` blocks where `json_encode()` with `JSON_HEX_*` flags is required.

---

## Task 3 — Add a CSP and Live with It

### What I Did
1. Added `includes/csp.php` at the top of the PHP entrypoints (before any HTML output) sending a strict policy without `'unsafe-inline'`:
   ```http
   Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; object-src 'none'; base-uri 'self'; frame-ancestors 'none'
   ```
2. Inspected Chrome DevTools **Console** to record every violation triggered when inline `<script>` blocks or inline event handlers (`onload`, `onclick`, `onerror`) were refused under `script-src 'self'`.
3. Removed all inline scripts and inline event attributes from the PHP views and moved the JavaScript into external files under `assets/` (`assets/comments.js` and `assets/destinations.js`) loaded with `<script src="..." defer></script>`.

### Violations Recorded & Fixes Applied
* **Violation 1 — Inline `<script>` block refused:** `Refused to execute inline script because it violates the following Content Security Policy directive: "script-src 'self'"`.
  * *Fix:* Moved the script logic into external `.js` files in `assets/` and passed server data via escaped `data-*` attributes instead of inline JS variables.
* **Violation 2 — Inline event handler attributes refused:** `Refused to execute inline event handler because it violates the following Content Security Policy directive: "script-src 'self'"`.
  * *Fix:* Replaced inline HTML attributes (`onclick`, `onerror`) with `addEventListener()` bindings inside the external `.js` files.

### Architectural Note
* **Why the policy is a net rather than a fix:** A Content Security Policy acts as a browser-enforced defense-in-depth safety net that blocks unauthorized script execution if an injection bug slips through, whereas context-aware output escaping fixes the root vulnerability in the application code.

# Week 14 — Canvas, SVG & AI-Assisted Development

This repository folder contains my completed work for **Week 14 (Lessons 1 and 2)**, organized by lesson and task.

---

## Lesson 1 of 2 — Canvas & SVG

### Task 1 — Hand-write an SVG Icon
* **What I built:** A hand-written, inline `<svg>` icon (`PulseNode Logo`) composed of three distinct geometric primitives (`<circle>`, `<rect>`, and `<path>`) inside a `viewBox="0 0 100 100"` coordinate grid.
* **Key implementation details:**
  * Removed all fixed `width`, `height`, and `fill` attributes from the HTML markup so styling is controlled 100% from `style.css`.
  * Styled the circular background using `fill: currentColor`, proving that the icon dynamically inherits its parent container's text color across multiple instances on the same page.
  * Added smooth CSS `:hover` color transitions and displayed the exact same SVG markup at **24 px**, **96 px**, and **300 px** without any pixelation.
  * Made the icon accessible to screen readers using `role="img"` and `<title>PulseNode Logo</title>`.

### Task 2 — Draw on a Canvas
* **What I built:** Two HTML5 `<canvas>` elements sized explicitly via HTML `width="420"` and `height="220"` attributes, paired with JavaScript 2D drawing routines in `script.js`.
* **Key implementation details:**
  * **Five primitives canvas:** Drew a filled rectangle (`fillRect`), an outlined rectangle (`strokeRect`), a circle (`arc`), a triangle (`beginPath`, `moveTo`, `lineTo`, `closePath`), and a centered text label (`fillText`), isolating paths with `beginPath()` so no accidental connecting lines appear.
  * **Redrawable bar chart canvas:** Rendered a five-bar chart from a numeric array, positioning every bar on the bottom baseline via `y = baselineY - barHeight` and printing its numeric value above each bar. Wired a button that calls `clearRect()` to wipe the drawing buffer before redrawing with new random values.

### Task 3 — Build the Same Chart Twice
* **What I built:** An interactive SVG bar chart generated dynamically (`document.createElementNS`) from the exact same data array used by the Canvas chart, plus deliberate fault tests and an architectural comparison.
* **Key implementation details:**
  * **SVG interactivity:** Added CSS `:hover` color highlights and direct DOM `click` listeners on each `<rect>` element to report the clicked bar's index and value without writing manual coordinate hit-testing math.
  * **Deliberate Canvas faults tested:**
    1. *Removing `ctx.beginPath()` before the triangle:* Left the triangle path connected to the circle's subpath, causing `ctx.fill()` to draw a connecting edge between them and fill both as a single merged shape.
    2. *Sizing `<canvas>` in CSS instead of HTML attributes:* Left the internal drawing buffer at `300 × 150` bitmap pixels while CSS stretched it to `420 × 220` CSS pixels, blurring and distorting all lines and text.
  * **Architecture recommendation:** Documented why **SVG** is better for a 12-bar dashboard (minimal DOM overhead, built-in hover/click events, crisp responsive scaling) while **Canvas** is better for a live 10,000-point visualiser (immediate-mode pixel rendering avoids expensive DOM layout/recalculation bottlenecks at 60 fps).

---

## Lesson 2 of 2 — AI-Assisted Development

### Task 1 — The Same Request, Twice
* **What I built:** Generated and saved two separate implementations of a paginated student-list helper (`vague_students.php` and `constrained_students.php`) alongside a local MySQL database seed script (`school_db.sql`) to compare how prompt specificity affects code quality.
* **Key implementation details:**
  * **Vague prompt (`vague_students.php`):** Produced procedural `mysqli` code with hardcoded credentials, unvalidated `$_GET['page']` string interpolation inside SQL (`LIMIT $offset, $limit`), unescaped HTML `echo` output, guessed column names (`name` instead of `full_name`), and no `ORDER BY` clause.
  * **Constrained prompt (`constrained_students.php`):** Specified PHP 8.2 + PDO, the real 7-column `students` schema, `PDO::ATTR_EMULATE_PREPARES => false`, `PDO::PARAM_INT` bindings, page clamping, deterministic `ORDER BY id ASC`, and UTF-8 `htmlspecialchars()` output escaping.
  * Documented all concrete differences and named two security defects in the vague output: **SQL Injection (`CWE-89`)** and **Stored Cross-Site Scripting / XSS (`CWE-79`)**.

### Task 2 — Break It, Then Fix It Properly
* **What I built:** Demonstrated real exploits against the untouched `vague_students.php` file, then wrote a hardened replacement (`task2-fixed.php`) from scratch.
* **Key implementation details:**
  * **Demonstrated defects:** Passing `?page=0` or `?page=-1` caused `$offset` to become negative (`-10`), crashing MySQL with a fatal syntax error (`LIMIT -10, 10`), while unescaped table cells allowed stored `<script>` payloads to execute in the browser.
  * **Why the fix works:** Used `filter_var(..., FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])` to reject non-integer or `< 1` inputs, clamped upper page bounds against `SELECT COUNT(*)`, bound `:limit` and `:offset` as `PDO::PARAM_INT` with emulated prepares disabled, and escaped all rendered output using `htmlspecialchars(..., ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')`.

### Task 3 — Hunt a Hallucination
* **What I built:** Audited AI-suggested utilities across **PHP PDO**, **Bootstrap 5.3**, and **Alpine.js 3** against their official documentation and recorded the results in a verification table.
* **Key implementation details:**
  * **Verified real features:** `PDO::FETCH_GROUP`, `PDO::FETCH_UNIQUE`, Bootstrap's single-line `.text-truncate`, and Alpine's `x-model.debounce.300ms`.
  * **Caught hallucinations:** Bootstrap `.text-truncate-2` / `.line-clamp-2` (blended Tailwind's `line-clamp` naming into Bootstrap) and Alpine `x-query` (non-existent core directive).
  * Documented how to handle unverified symbols by checking vendored local assets (`bootstrap-5.3.3.min.css`, `alpine-3.17.5.min.js`) directly and falling back to documented web standards (`-webkit-line-clamp: 2` in CSS and `URLSearchParams` inside `x-effect`).
# Week 13 — Modern Media & Upgrading the Student Directory

This folder holds my Week 13 lab work. In **Lesson 1**, I worked on making images, graphics, and icons lighter and cleaner on the web. In **Lesson 2**, I took our PHP/MySQL Student Directory and styled it with locally saved **Bootstrap 5.3.3** and **Alpine.js 3.17.5** so everything runs locally without relying on external CDNs.

---

## Lesson 1: Responsive Images, Canvas & Inline SVGs

### Task 1: Responsive Images (`srcset`, `sizes` & Modern Formats)
* I created different image sizes (`480w`, `800w`, `1200w`) and modern formats so phones don't have to download huge desktop images.
* I used `srcset` and `sizes` along with `width`, `height`, and `loading="lazy"` so the layout doesn't jump around while loading and off-screen images wait until needed.
* I checked the **Network** tab in Chrome DevTools using mobile and desktop viewports to confirm the browser picks the right file size for each screen.

### Task 2: Drawing on HTML5 `<canvas>`
* I grabbed the 2D drawing context (`getContext('2d')`) in JavaScript to draw shapes, lines, fills, and text straight onto the canvas.
* I used `clearRect` and coordinate math so redraws stay clean instead of stacking old drawings on top of each other.

### Task 3: Hover-Styled Inline SVGs & Accessibility
* I placed `<svg>` code directly inside the HTML so icons stay sharp at any zoom level and don't need extra image requests.
* I styled hover and focus effects (`fill`, `stroke`, and smooth transitions) in CSS.
* I added proper attributes like `role="img"`, `<title>`, or `aria-hidden="true"` so screen readers know what matters and what is just visual decoration.

---

## Lesson 2: Vendored Bootstrap & Alpine.js Student Directory

### Task 1: Saving Assets Locally & Wiring Up the Grid
* Instead of linking to a CDN, I saved `bootstrap-5.3.3.min.css`, `bootstrap-5.3.3.bundle.min.js`, and `alpine-3.17.5.min.js` right inside `vendor/`.
* In `index.php`, I loaded Bootstrap's CSS first and `custom.css` right after it so my custom styles can override Bootstrap cleanly, then put the scripts at the bottom before `</body>`.
* I laid out the student cards using Bootstrap's grid (`container` → `row` → `col-12 col-md-6 col-lg-4`) so it shows 1 column on phones, 2 on tablets, and 3 on desktop screens, pulling data from MySQL with PDO.
* After uploading the files and `vendor/` folder, I checked DevTools **Network** (with **Disable cache** turned on) to make sure every file returned `200` locally with no external CDN requests.

### Task 2: Custom Teal Theme, Validation Alerts & Live Filtering
* I changed `--bs-primary` to `#0f766e` (teal) inside `assets/css/custom.css` so buttons, links, and focused inputs match the theme without touching Bootstrap's core files.
* When someone submits the form with missing or short fields, PHP catches the error and shows a Bootstrap `alert alert-danger` box with escaped text (`htmlspecialchars`).
* Typing in the search box filters the cards right away using Alpine's `x-model="query"`—no page reload needed.
* I used `x-text` instead of `x-html` to display student names and courses, so entering something like `<b>Test</b>` shows up safely as plain text instead of running HTML tags.

### Task 3: Slow 3G Check & What I'd Do for Capstone

#### Slow 3G Comparison (Cache Disabled)

| What I Measured | Week 10 (Plain / Hand-Written CSS) | Week 13 (Bootstrap + Alpine.js) |
| :--- | :---: | :---: |
| **Transferred Size** | `[put your Week 10 KB here]` | `[put your Week 13 KB here]` |
| **Load / Finish Time** | `[put your Week 10 time here]` | `[put your Week 13 time here]` |

#### Would I Keep Bootstrap for My Capstone?
Yes, I would **keep Bootstrap** for my capstone project—and if file size starts getting heavy, I can trim out parts I don't use. Loading Bootstrap and Alpine.js from scratch on a slow connection takes more data and time on the very first visit than simple hand-written CSS, which you really notice on Slow 3G with caching off. Once the browser caches them, though, repeat loads are fast, and having a ready-made grid, form inputs, and alert boxes saves a ton of time and CSS headaches as a project grows. Pairing Bootstrap with Alpine.js also gives me quick, interactive filtering without setting up a heavy frontend framework.
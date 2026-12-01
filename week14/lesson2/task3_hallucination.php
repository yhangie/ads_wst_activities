<?php
declare(strict_types=1);

$pdo = new PDO(
    'mysql:host=127.0.0.1;dbname=school_db;charset=utf8mb4',
    'root',
    '',
    [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]
);

// Verified PHP PDO constant: PDO::FETCH_GROUP
$groupedStmt = $pdo->query(
    'SELECT course_code, student_number, full_name, year_level
     FROM students
     ORDER BY course_code ASC, full_name ASC'
);
$studentsByCourse = $groupedStmt->fetchAll(PDO::FETCH_GROUP | PDO::FETCH_ASSOC);

// Verified PHP PDO constant: PDO::FETCH_UNIQUE
$uniqueStmt = $pdo->query(
    'SELECT student_number, full_name, course_code
     FROM students
     ORDER BY student_number ASC'
);
$studentsByNumber = $uniqueStmt->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Task 3 — Hunt a Hallucination</title>
  <style>
    * { box-sizing: border-box; }
    body {
      font-family: system-ui, -apple-system, sans-serif;
      max-width: 960px;
      margin: 2rem auto;
      padding: 0 1rem;
      color: #1e293b;
      background: #f8fafc;
    }
    .filter-box {
      background: #ffffff;
      border: 1px solid #cbd5e1;
      border-radius: 8px;
      padding: 1rem;
      margin-bottom: 1.5rem;
    }
    label { display: block; font-weight: 600; margin-bottom: 0.4rem; }
    input[type="text"] {
      width: 100%;
      padding: 0.55rem 0.75rem;
      border: 1px solid #94a3b8;
      border-radius: 6px;
      font-size: 0.95rem;
    }
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 1rem;
      margin-bottom: 1.75rem;
    }
    .card {
      background: #ffffff;
      border: 1px solid #cbd5e1;
      border-radius: 8px;
      overflow: hidden;
    }
    .card-header {
      background: #f1f5f9;
      padding: 0.65rem 0.9rem;
      font-weight: 700;
      border-bottom: 1px solid #cbd5e1;
    }
    .card ul { list-style: none; margin: 0; padding: 0; }
    .card li {
      padding: 0.55rem 0.9rem;
      border-bottom: 1px solid #e2e8f0;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    .card li:last-child { border-bottom: none; }
    table {
      width: 100%;
      border-collapse: collapse;
      background: #ffffff;
    }
    th, td {
      border: 1px solid #cbd5e1;
      padding: 0.6rem 0.75rem;
      text-align: left;
    }
    th { background: #f1f5f9; }
    .badge-ok {
      background: #dcfce7;
      color: #166534;
      padding: 0.15rem 0.45rem;
      border-radius: 4px;
      font-weight: 700;
      font-size: 0.8rem;
    }
    .badge-bad {
      background: #fee2e2;
      color: #991b1b;
      padding: 0.15rem 0.45rem;
      border-radius: 4px;
      font-weight: 700;
      font-size: 0.8rem;
    }
  </style>
</head>
<body>
  <h1>Task 3 — Hallucination Verification</h1>

  <div class="filter-box">
    <label for="course-filter">
      Filter Course (Verified <code>x-model.debounce.300ms</code> + <code>URLSearchParams</code> sync)
    </label>
    <input id="course-filter" type="text" placeholder="e.g. BSIT, BSCS, BSIS" />
  </div>

  <h2>1. Verified <code>PDO::FETCH_GROUP</code> Output</h2>
  <div class="grid" id="course-grid">
    <?php foreach ($studentsByCourse as $courseCode => $members): ?>
      <div class="card course-card" data-course="<?= e(strtolower($courseCode)) ?>">
        <div class="card-header"><?= e($courseCode) ?> (<?= count($members) ?>)</div>
        <ul>
          <?php foreach ($members as $student): ?>
            <li><?= e($student['student_number']) ?> — <?= e($student['full_name']) ?> (Yr <?= (int) $student['year_level'] ?>)</li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endforeach; ?>
  </div>

  <h2>2. Documentation Verification Summary</h2>
  <table>
    <thead>
      <tr>
        <th>Library</th>
        <th>Claimed Name</th>
        <th>Result</th>
        <th>Official Docs</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>PHP PDO</td>
        <td><code>PDO::FETCH_GROUP</code></td>
        <td><span class="badge-ok">Exists</span></td>
        <td><a href="https://www.php.net/manual/en/pdostatement.fetchall.php" target="_blank" rel="noopener">PHP Manual: fetchAll</a></td>
      </tr>
      <tr>
        <td>PHP PDO</td>
        <td><code>PDO::FETCH_UNIQUE</code></td>
        <td><span class="badge-ok">Exists</span></td>
        <td><a href="https://www.php.net/manual/en/pdo.constants.php" target="_blank" rel="noopener">PHP Manual: PDO Constants</a></td>
      </tr>
      <tr>
        <td>Bootstrap 5.3</td>
        <td><code>.text-truncate</code></td>
        <td><span class="badge-ok">Exists (1-line only)</span></td>
        <td><a href="https://getbootstrap.com/docs/5.3/helpers/text-truncation/" target="_blank" rel="noopener">Bootstrap 5.3: Text Truncation</a></td>
      </tr>
      <tr>
        <td>Bootstrap 5.3</td>
        <td><code>.text-truncate-2</code> / <code>.line-clamp-2</code></td>
        <td><span class="badge-bad">Hallucinated</span></td>
        <td><a href="https://getbootstrap.com/docs/5.3/helpers/text-truncation/" target="_blank" rel="noopener">Bootstrap 5.3: Text Truncation</a></td>
      </tr>
      <tr>
        <td>Alpine.js 3</td>
        <td><code>x-model.debounce.300ms</code></td>
        <td><span class="badge-ok">Exists</span></td>
        <td><a href="https://alpinejs.dev/directives/model#debounce" target="_blank" rel="noopener">Alpine.js: x-model</a></td>
      </tr>
      <tr>
        <td>Alpine.js 3</td>
        <td><code>x-query</code></td>
        <td><span class="badge-bad">Hallucinated</span></td>
        <td><a href="https://alpinejs.dev/essentials/state" target="_blank" rel="noopener">Alpine.js: State &amp; Directives</a></td>
      </tr>
    </tbody>
  </table>

  <script>
    const input = document.getElementById('course-filter');
    const cards = document.querySelectorAll('.course-card');
    let timer;

    function applyFilter(query) {
      const normalized = query.trim().toLowerCase();
      cards.forEach((card) => {
        const course = card.dataset.course || '';
        card.style.display = !normalized || course.includes(normalized) ? '' : 'none';
      });

      const url = new URL(window.location);
      if (normalized) {
        url.searchParams.set('course', query.trim());
      } else {
        url.searchParams.delete('course');
      }
      window.history.replaceState({}, '', url);
    }

    const initial = new URLSearchParams(window.location.search).get('course') || '';
    input.value = initial;
    applyFilter(initial);

    input.addEventListener('input', () => {
      clearTimeout(timer);
      timer = setTimeout(() => applyFilter(input.value), 300);
    });
  </script>
</body>
</html>
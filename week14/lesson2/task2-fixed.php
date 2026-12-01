<?php
declare(strict_types=1);

/**
 * Escapes values safely for HTML output in UTF-8.
 */
function e(string|int|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Retrieves a validated, parameterized page of student records.
 */
function fetchStudentsPage(PDO $pdo, mixed $rawPage, int $perPage = 10): array
{
    // Reject non-integers and page numbers < 1 before any arithmetic
    $validatedPage = filter_var($rawPage, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);
    $page = ($validatedPage === false) ? 1 : $validatedPage;
    $perPage = max(1, min(50, $perPage));

    // Clamp page number to valid total pages
    $totalRows = (int) $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
    $totalPages = max(1, (int) ceil($totalRows / $perPage));
    $page = min($page, $totalPages);
    $offset = ($page - 1) * $perPage;

    // Bind LIMIT and OFFSET strictly as integers with emulated prepares disabled
    $stmt = $pdo->prepare(
        'SELECT id, student_number, full_name, email, course_code, year_level, created_at
         FROM students
         ORDER BY id ASC
         LIMIT :limit OFFSET :offset'
    );
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    return [
        'rows'       => $stmt->fetchAll(PDO::FETCH_ASSOC),
        'page'       => $page,
        'perPage'    => $perPage,
        'totalRows'  => $totalRows,
        'totalPages' => $totalPages,
    ];
}

$errorMessage = null;
$result = [
    'rows'       => [],
    'page'       => 1,
    'perPage'    => 10,
    'totalRows'  => 0,
    'totalPages' => 1,
];

try {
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

    $result = fetchStudentsPage($pdo, $_GET['page'] ?? 1, 10);
} catch (Throwable $exception) {
    $errorMessage = 'Unable to load student records at this time.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Task 2 — Hardened Student Pagination</title>
  <style>
    body {
      font-family: system-ui, -apple-system, sans-serif;
      max-width: 900px;
      margin: 2rem auto;
      padding: 0 1rem;
      color: #1e293b;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin: 1rem 0;
    }
    th, td {
      border: 1px solid #cbd5e1;
      padding: 0.55rem 0.75rem;
      text-align: left;
    }
    th {
      background: #f8fafc;
    }
    .alert {
      background: #fee2e2;
      color: #991b1b;
      padding: 0.75rem 1rem;
      border-radius: 6px;
    }
    .pagination a {
      display: inline-block;
      margin-right: 0.4rem;
      padding: 0.35rem 0.65rem;
      border: 1px solid #cbd5e1;
      border-radius: 4px;
      text-decoration: none;
      color: #0f172a;
    }
    .pagination a.active {
      background: #2563eb;
      color: #ffffff;
      border-color: #2563eb;
      font-weight: 700;
    }
  </style>
</head>
<body>
  <h1>Student Directory (Hardened Pagination)</h1>

  <?php if ($errorMessage !== null): ?>
    <div class="alert"><?= e($errorMessage) ?></div>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Student No.</th>
          <th>Full Name</th>
          <th>Email</th>
          <th>Course</th>
          <th>Year</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($result['rows'])): ?>
          <tr>
            <td colspan="6">No student records found.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($result['rows'] as $row): ?>
            <tr>
              <td><?= e((string) $row['id']) ?></td>
              <td><?= e((string) $row['student_number']) ?></td>
              <td><?= e((string) $row['full_name']) ?></td>
              <td><?= e((string) $row['email']) ?></td>
              <td><?= e((string) $row['course_code']) ?></td>
              <td><?= e((string) $row['year_level']) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>

    <nav class="pagination" aria-label="Pagination">
      <span>Page <?= e((string) $result['page']) ?> of <?= e((string) $result['totalPages']) ?>:</span>
      <?php for ($i = 1; $i <= $result['totalPages']; $i++): ?>
        <a href="?page=<?= $i ?>" class="<?= $i === $result['page'] ? 'active' : '' ?>"><?= $i ?></a>
      <?php endfor; ?>
    </nav>
  <?php endif; ?>
</body>
</html>
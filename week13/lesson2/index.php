<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

$errors = [];
$oldInput = [
    'name'   => '',
    'course' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldInput['name'] = trim((string) ($_POST['name'] ?? ''));
    $oldInput['course'] = trim((string) ($_POST['course'] ?? ''));

    if ($oldInput['name'] === '') {
        $errors[] = 'Student name is required.';
    } elseif (mb_strlen($oldInput['name']) < 2) {
        $errors[] = 'Student name must be at least 2 characters long.';
    }

    if ($oldInput['course'] === '') {
        $errors[] = 'Course is required.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('INSERT INTO students (name, course) VALUES (:name, :course)');
        $stmt->execute([
            ':name'   => $oldInput['name'],
            ':course' => $oldInput['course'],
        ]);

        header('Location: index.php');
        exit;
    }
}

$stmt = $pdo->query('SELECT id, name, course FROM students ORDER BY id DESC');
$students = $stmt->fetchAll();

$studentsJson = json_encode(
    $students,
    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Student Directory — Week 13 Lesson 2</title>

  <!-- 1. Vendored Bootstrap CSS loaded FIRST -->
  <link rel="stylesheet" href="vendor/bootstrap-5.3.3.min.css" />
  <!-- 2. Custom stylesheet loaded AFTER Bootstrap so overrides win -->
  <link rel="stylesheet" href="assets/custom.css" />
</head>
<body>
  <main class="container py-4" x-data="studentApp()">
    <header class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
      <div>
        <h1 class="h3 mb-1">Student Directory</h1>
        <p class="text-secondary mb-0">Vendored Bootstrap grid + live Alpine.js filter</p>
      </div>
      <button type="button" class="btn btn-primary" @click="query = ''">
        Clear Filter
      </button>
    </header>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger" role="alert">
        <strong>Please fix the following issues:</strong>
        <ul class="mb-0 mt-1">
          <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <section class="card shadow-sm mb-4" aria-label="Add student form">
      <div class="card-body">
        <h2 class="h5 card-title mb-3">Add Student</h2>
        <form method="POST" action="index.php" class="row g-3">
          <div class="col-12 col-md-6">
            <label for="studentName" class="form-label">Student Name</label>
            <input
              id="studentName"
              name="name"
              type="text"
              class="form-control"
              value="<?= htmlspecialchars($oldInput['name'], ENT_QUOTES, 'UTF-8') ?>"
              placeholder="e.g., Sofia Ramos or &lt;b&gt;Test&lt;/b&gt;"
            />
          </div>
          <div class="col-12 col-md-6">
            <label for="studentCourse" class="form-label">Course / Program</label>
            <input
              id="studentCourse"
              name="course"
              type="text"
              class="form-control"
              value="<?= htmlspecialchars($oldInput['course'], ENT_QUOTES, 'UTF-8') ?>"
              placeholder="e.g., BS Information Technology"
            />
          </div>
          <div class="col-12">
            <button type="submit" class="btn btn-primary">Save Student</button>
          </div>
        </form>
      </div>
    </section>

    <section class="mb-4" aria-label="Filter students">
      <label for="filterInput" class="form-label">Live Filter (Name or Course)</label>
      <input
        id="filterInput"
        type="search"
        class="form-control"
        placeholder="Type to filter students..."
        x-model="query"
      />
    </section>

    <section aria-label="Student list">
      <div class="row g-3">
        <template x-for="student in filteredStudents" :key="student.id">
          <div class="col-12 col-md-6 col-lg-4">
            <article class="card h-100 shadow-sm">
              <div class="card-body">
                <h2 class="h5 card-title" x-text="student.name"></h2>
                <p class="card-text text-secondary mb-3" x-text="student.course"></p>
                <a
                  href="#selected-student"
                  class="btn btn-sm btn-primary"
                  @click.prevent="selectedStudent = student"
                >
                  Select
                </a>
              </div>
            </article>
          </div>
        </template>
      </div>

      <p class="alert alert-secondary mt-3 mb-0" x-show="filteredStudents.length === 0">
        No students match "<span x-text="query"></span>".
      </p>
    </section>
  </main>

  <!-- Vendored Bootstrap Bundle JS before </body> -->
  <script src="vendor/bootstrap-5.3.3.bundle.min.js"></script>
  <!-- Vendored Alpine.js loaded with defer -->
  <script src="vendor/alpine-3.17.5.min.js" defer></script>
  <script>
    function studentApp() {
      return {
        query: '',
        selectedStudent: null,
        students: <?= $studentsJson ?: '[]' ?>,
        get filteredStudents() {
          const term = this.query.trim().toLowerCase();
          if (!term) {
            return this.students;
          }
          return this.students.filter((student) => {
            const nameText = String(student.name ?? '').toLowerCase();
            const courseText = String(student.course ?? '').toLowerCase();
            return nameText.includes(term) || courseText.includes(term);
          });
        }
      };
    }
  </script>
</body>
</html>
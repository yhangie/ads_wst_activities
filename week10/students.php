<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

require __DIR__ . '/db.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $deleteId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($deleteId) {
        $delStmt = $pdo->prepare('DELETE FROM students WHERE id = ?');
        $delStmt->execute([$deleteId]);
    }
    header('Location: students.php?deleted=1');
    exit;
}

$deletedNotice = (isset($_GET['deleted']) && $_GET['deleted'] === '1') ? 'Student deleted.' : '';
$search = trim((string)($_GET['q'] ?? ''));

if ($search !== '') {
    $stmt = $pdo->prepare(
        'SELECT id, full_name, email, year_level
         FROM students
         WHERE full_name LIKE ? OR email LIKE ?
         ORDER BY full_name ASC, id ASC'
    );
    $wildcard = '%' . $search . '%';
    $stmt->execute([$wildcard, $wildcard]);
} else {
    $stmt = $pdo->prepare(
        'SELECT id, full_name, email, year_level
         FROM students
         ORDER BY full_name ASC, id ASC'
    );
    $stmt->execute();
}

$students = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students</title>
</head>
<body>
    <h1>Students</h1>
    <p><a href="add-student.php">Add Student</a> | <a href="login.php">Login</a></p>

    <form method="GET" action="students.php">
        <label for="q">Search:</label>
        <input
            type="text"
            id="q"
            name="q"
            value="<?= e($search) ?>"
            placeholder="Search name or email"
        >
        <button type="submit">Search</button>
        <?php if ($search !== ''): ?>
            <a href="students.php">Reset</a>
        <?php endif; ?>
    </form>

    <?php if ($deletedNotice !== ''): ?>
        <p><?= e($deletedNotice) ?></p>
    <?php endif; ?>

    <?php if (count($students) === 0): ?>
        <p>No student records found.</p>
    <?php else: ?>
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Year Level</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td>
                            <a href="student.php?id=<?= (int)$student['id'] ?>">
                                <?= e((string)$student['full_name']) ?>
                            </a>
                        </td>
                        <td><?= e((string)$student['email']) ?></td>
                        <td><?= (int)$student['year_level'] ?></td>
                        <td>
                            <a href="edit-student.php?id=<?= (int)$student['id'] ?>">Edit</a>
                            <form method="POST" action="students.php" style="display:inline;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int)$student['id'] ?>">
                                <button type="submit" onclick="return confirm('Delete this student?');">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
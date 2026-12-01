<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

require __DIR__ . '/db.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    http_response_code(404);
    exit('404 Not Found: Student does not exist.');
}

$stmt = $pdo->prepare(
    'SELECT id, full_name, email, year_level, created_at
     FROM students
     WHERE id = ?
     LIMIT 1'
);
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    http_response_code(404);
    exit('404 Not Found: Student does not exist.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Details</title>
</head>
<body>
    <p><a href="students.php">Back to Students</a> | <a href="edit-student.php?id=<?= (int)$student['id'] ?>">Edit</a></p>
    <h1><?= e((string)$student['full_name']) ?></h1>
    <p><strong>Email:</strong> <?= e((string)$student['email']) ?></p>
    <p><strong>Year Level:</strong> <?= (int)$student['year_level'] ?></p>
    <p><strong>Created At:</strong> <?= e((string)$student['created_at']) ?></p>
</body>
</html>
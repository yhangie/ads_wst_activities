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

$selectStmt = $pdo->prepare(
    'SELECT id, full_name, email, year_level FROM students WHERE id = ? LIMIT 1'
);
$selectStmt->execute([$id]);
$student = $selectStmt->fetch();

if (!$student) {
    http_response_code(404);
    exit('404 Not Found: Student does not exist.');
}

$errors = [];
$fullName = (string)$student['full_name'];
$email = (string)$student['email'];
$yearLevel = (string)$student['year_level'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim((string)($_POST['full_name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $yearLevel = trim((string)($_POST['year_level'] ?? '1'));

    if ($fullName === '') {
        $errors[] = 'Full name is required.';
    } elseif (mb_strlen($fullName) > 120) {
        $errors[] = 'Full name must be 120 characters or fewer.';
    }

    if ($email === '') {
        $errors[] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 120) {
        $errors[] = 'Please enter a valid email address.';
    }

    $parsedYear = filter_var($yearLevel, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 6]]);
    if ($parsedYear === false) {
        $errors[] = 'Year level must be between 1 and 6.';
    }

    if (!$errors) {
        try {
            $updateStmt = $pdo->prepare(
                'UPDATE students SET full_name = ?, email = ?, year_level = ? WHERE id = ?'
            );
            $updateStmt->execute([$fullName, $email, $parsedYear, $id]);

            header('Location: student.php?id=' . $id);
            exit;
        } catch (PDOException $e) {
            if ((int)$e->getCode() === 23000 || (isset($e->errorInfo[1]) && (int)$e->errorInfo[1] === 1062)) {
                $errors[] = 'That email is already registered.';
            } else {
                $errors[] = 'Could not update student record.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
</head>
<body>
    <p><a href="students.php">Back to Students</a> | <a href="student.php?id=<?= (int)$id ?>">View Details</a></p>
    <h1>Edit Student</h1>

    <?php foreach ($errors as $msg): ?>
        <p><?= e($msg) ?></p>
    <?php endforeach; ?>

    <form method="POST" action="edit-student.php?id=<?= (int)$id ?>">
        <div>
            <label for="full_name">Full Name:</label><br>
            <input type="text" id="full_name" name="full_name" value="<?= e($fullName) ?>" required>
        </div>
        <div>
            <label for="email">Email:</label><br>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" required>
        </div>
        <div>
            <label for="year_level">Year Level:</label><br>
            <input type="number" id="year_level" name="year_level" min="1" max="6" value="<?= e($yearLevel) ?>" required>
        </div>
        <br>
        <button type="submit">Update Student</button>
    </form>
</body>
</html>
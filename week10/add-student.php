<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

require __DIR__ . '/db.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$errors = [];
$fullName = '';
$email = '';
$yearLevel = '1';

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
            $stmt = $pdo->prepare(
                'INSERT INTO students (full_name, email, year_level) VALUES (?, ?, ?)'
            );
            $stmt->execute([$fullName, $email, $parsedYear]);

            $newId = (int)$pdo->lastInsertId();
            header('Location: student.php?id=' . $newId);
            exit;
        } catch (PDOException $e) {
            if ((int)$e->getCode() === 23000 || (isset($e->errorInfo[1]) && (int)$e->errorInfo[1] === 1062)) {
                $errors[] = 'That email is already registered.';
            } else {
                $errors[] = 'Could not save student record.';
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
    <title>Add Student</title>
</head>
<body>
    <p><a href="students.php">Back to Students</a></p>
    <h1>Add Student</h1>

    <?php foreach ($errors as $msg): ?>
        <p><?= e($msg) ?></p>
    <?php endforeach; ?>

    <form method="POST" action="add-student.php">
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
        <button type="submit">Save Student</button>
    </form>
</body>
</html>
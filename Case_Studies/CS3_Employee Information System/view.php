<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if ($id === false || $id === null) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, employee_number, full_name, email, department, shift_number FROM employees WHERE id = :id');
$stmt->execute([':id' => $id]);
$row = $stmt->fetch();

if (!$row) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Employee #<?= e($row['id']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="narrow">
    <h1>Employee Details</h1>

    <dl>
        <dt>ID</dt>
        <dd><?= e($row['id']) ?></dd>

        <dt>Employee Number</dt>
        <dd><?= e($row['employee_number']) ?></dd>

        <dt>Full Name</dt>
        <dd><?= e($row['full_name']) ?></dd>

        <dt>Email</dt>
        <dd><?= e($row['email']) ?></dd>

        <dt>Department</dt>
        <dd><?= e($row['department']) ?></dd>

        <dt>Shift Number</dt>
        <dd><?= e($row['shift_number']) ?></dd>
    </dl>

    <div class="links">
        <a href="index.php">&larr; Back</a>
        <a href="edit.php?id=<?= e($row['id']) ?>">Edit</a>
        <a href="delete.php?id=<?= e($row['id']) ?>">Delete</a>
    </div>
</body>
</html>
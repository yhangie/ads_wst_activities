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

$stmt = $pdo->prepare('SELECT id, service_name, category, fee, available_slots FROM services WHERE id = :id');
$stmt->execute([':id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Service #<?= e($record['id']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="narrow">
    <h1>Service Details</h1>

    <dl>
        <dt>ID</dt>
        <dd><?= e($record['id']) ?></dd>

        <dt>Service Name</dt>
        <dd><?= e($record['service_name']) ?></dd>

        <dt>Category</dt>
        <dd><?= e($record['category']) ?></dd>

        <dt>Fee</dt>
        <dd><?= e(number_format((float)$record['fee'], 2)) ?></dd>

        <dt>Available Slots</dt>
        <dd><?= e($record['available_slots']) ?></dd>
    </dl>

    <div class="links">
        <a href="index.php">&larr; Back</a>
        <a href="edit.php?id=<?= e($record['id']) ?>">Edit</a>
        <a href="delete.php?id=<?= e($record['id']) ?>">Delete</a>
    </div>
</body>
</html>
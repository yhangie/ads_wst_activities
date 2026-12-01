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

$stmt = $pdo->prepare('SELECT id, equipment_name, brand, storage_location, quantity FROM equipment WHERE id = :id');
$stmt->execute([':id' => $id]);
$item = $stmt->fetch();

if (!$item) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Equipment #<?= e($item['id']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="narrow">
    <h1>Equipment Details</h1>

    <dl>
        <dt>ID</dt>
        <dd><?= e($item['id']) ?></dd>

        <dt>Equipment Name</dt>
        <dd><?= e($item['equipment_name']) ?></dd>

        <dt>Brand</dt>
        <dd><?= e($item['brand']) ?></dd>

        <dt>Storage Location</dt>
        <dd><?= e($item['storage_location']) ?></dd>

        <dt>Quantity</dt>
        <dd><?= e($item['quantity']) ?></dd>
    </dl>

    <div class="links">
        <a href="index.php">&larr; Back</a>
        <a href="edit.php?id=<?= e($item['id']) ?>">Edit</a>
        <a href="delete.php?id=<?= e($item['id']) ?>">Delete</a>
    </div>
</body>
</html>
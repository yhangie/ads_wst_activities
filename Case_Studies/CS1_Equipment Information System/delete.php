<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);

    if ($id !== false && $id !== null) {
        $stmt = $pdo->prepare('DELETE FROM equipment WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }

    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if ($id === false || $id === null) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, equipment_name, storage_location FROM equipment WHERE id = :id');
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
    <title>Delete Equipment #<?= e($item['id']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="narrow">
    <h1>Delete Equipment</h1>

    <div class="warning">
        <p>Are you sure you want to permanently delete this equipment record?</p>
        <p><strong>Equipment Name:</strong> <?= e($item['equipment_name']) ?></p>
        <p><strong>Storage Location:</strong> <?= e($item['storage_location']) ?></p>
    </div>

    <form method="POST" action="delete.php" class="form-actions">
        <input type="hidden" name="id" value="<?= e($item['id']) ?>">
        <button type="submit">Confirm Delete</button>
        <a href="index.php">Cancel</a>
    </form>
</body>

</html>
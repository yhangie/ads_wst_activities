<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);

    if ($id !== false && $id !== null) {
        $stmt = $pdo->prepare('DELETE FROM services WHERE id = :id');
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

$stmt = $pdo->prepare('SELECT id, service_name, category FROM services WHERE id = :id');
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
    <title>Delete Service #<?= e($record['id']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="narrow">
    <h1>Delete Service</h1>

    <div class="warning">
        <p>Are you sure you want to permanently delete this service record?</p>
        <p><strong>Service Name:</strong> <?= e($record['service_name']) ?></p>
        <p><strong>Category:</strong> <?= e($record['category']) ?></p>
    </div>

    <form method="POST" action="delete.php" class="form-actions">
        <input type="hidden" name="id" value="<?= e($record['id']) ?>">
        <button type="submit">Confirm Delete</button>
        <a href="index.php">Cancel</a>
    </form>
</body>
</html>
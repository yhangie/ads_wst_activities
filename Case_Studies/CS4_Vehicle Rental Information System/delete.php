<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);

    if ($id !== false && $id !== null) {
        $stmt = $pdo->prepare('DELETE FROM rentals WHERE id = :id');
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

$stmt = $pdo->prepare('SELECT id, customer_name, vehicle_plate, rental_start, return_date FROM rentals WHERE id = :id');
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
    <title>Delete Rental #<?= e($row['id']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="narrow">
    <h1>Delete Rental</h1>

    <div class="warning">
        <p>Are you sure you want to permanently delete this rental record?</p>
        <p><strong>Customer Name:</strong> <?= e($row['customer_name']) ?></p>
        <p><strong>Vehicle Plate:</strong> <?= e($row['vehicle_plate']) ?></p>
        <p><strong>Rental Start:</strong> <?= e($row['rental_start']) ?></p>
        <p><strong>Return Date:</strong> <?= e($row['return_date']) ?></p>
    </div>

    <form method="POST" action="delete.php" class="form-actions">
        <input type="hidden" name="id" value="<?= e($row['id']) ?>">
        <button type="submit">Confirm Delete</button>
        <a href="index.php">Cancel</a>
    </form>
</body>
</html>
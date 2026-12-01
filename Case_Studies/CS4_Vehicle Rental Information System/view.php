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
    <title>View Rental #<?= e($row['id']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="narrow">
    <h1>Rental Details</h1>

    <dl>
        <dt>ID</dt>
        <dd><?= e($row['id']) ?></dd>

        <dt>Customer Name</dt>
        <dd><?= e($row['customer_name']) ?></dd>

        <dt>Vehicle Plate</dt>
        <dd><?= e($row['vehicle_plate']) ?></dd>

        <dt>Rental Start</dt>
        <dd><?= e($row['rental_start']) ?></dd>

        <dt>Return Date</dt>
        <dd><?= e($row['return_date']) ?></dd>
    </dl>

    <div class="links">
        <a href="index.php">&larr; Back</a>
        <a href="edit.php?id=<?= e($row['id']) ?>">Edit</a>
        <a href="delete.php?id=<?= e($row['id']) ?>">Delete</a>
    </div>
</body>
</html>
<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);

    if ($id === false || $id === null) {
        header('Location: index.php');
        exit;
    }

    $checkStmt = $pdo->prepare('SELECT id FROM rentals WHERE id = :id');
    $checkStmt->execute([':id' => $id]);
    if (!$checkStmt->fetch()) {
        header('Location: index.php');
        exit;
    }

    [$formData, $errors] = validateRentalInput($_POST);
    $formData['id'] = $id;

    if (empty($errors)) {
        $sql = 'UPDATE rentals
                SET customer_name = :customer_name,
                    vehicle_plate = :vehicle_plate,
                    rental_start = :rental_start,
                    return_date = :return_date
                WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':customer_name' => $formData['customer_name'],
            ':vehicle_plate' => $formData['vehicle_plate'],
            ':rental_start'  => $formData['rental_start'],
            ':return_date'   => $formData['return_date'],
            ':id'            => $id,
        ]);

        header('Location: index.php');
        exit;
    }
} else {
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

    $formData = [
        'id'            => $row['id'],
        'customer_name' => $row['customer_name'],
        'vehicle_plate' => $row['vehicle_plate'],
        'rental_start'  => $row['rental_start'],
        'return_date'   => $row['return_date'],
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Rental #<?= e($formData['id']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="narrow">
    <h1>Edit Rental #<?= e($formData['id']) ?></h1>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="edit.php">
        <input type="hidden" name="id" value="<?= e($formData['id']) ?>">

        <div class="field">
            <label for="customer_name">Customer Name</label>
            <input type="text" id="customer_name" name="customer_name" maxlength="100" required
                   value="<?= e($formData['customer_name']) ?>">
        </div>

        <div class="field">
            <label for="vehicle_plate">Vehicle Plate</label>
            <input type="text" id="vehicle_plate" name="vehicle_plate" maxlength="20" required
                   value="<?= e($formData['vehicle_plate']) ?>">
        </div>

        <div class="field">
            <label for="rental_start">Rental Start</label>
            <input type="date" id="rental_start" name="rental_start" required
                   value="<?= e($formData['rental_start']) ?>">
        </div>

        <div class="field">
            <label for="return_date">Return Date</label>
            <input type="date" id="return_date" name="return_date" required
                   value="<?= e($formData['return_date']) ?>">
        </div>

        <div class="form-actions">
            <button type="submit">Update Rental</button>
            <a href="index.php">Cancel</a>
        </div>
    </form>
</body>
</html>
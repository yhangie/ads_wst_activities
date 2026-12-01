<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$formData = [
    'customer_name' => '',
    'vehicle_plate' => '',
    'rental_start'  => '',
    'return_date'   => '',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$formData, $errors] = validateRentalInput($_POST);

    if (empty($errors)) {
        $sql = 'INSERT INTO rentals (customer_name, vehicle_plate, rental_start, return_date)
                VALUES (:customer_name, :vehicle_plate, :rental_start, :return_date)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':customer_name' => $formData['customer_name'],
            ':vehicle_plate' => $formData['vehicle_plate'],
            ':rental_start'  => $formData['rental_start'],
            ':return_date'   => $formData['return_date'],
        ]);

        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Rental</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="narrow">
    <h1>Add New Rental</h1>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="create.php">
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
            <button type="submit">Save Rental</button>
            <a href="index.php">Cancel</a>
        </div>
    </form>
</body>
</html>
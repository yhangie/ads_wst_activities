<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$formData = [
    'service_name'    => '',
    'category'        => '',
    'fee'             => '',
    'available_slots' => '',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$formData, $errors] = validateServiceInput($_POST);

    if (empty($errors)) {
        $sql = 'INSERT INTO services (service_name, category, fee, available_slots)
                VALUES (:service_name, :category, :fee, :available_slots)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':service_name'    => $formData['service_name'],
            ':category'        => $formData['category'],
            ':fee'             => $formData['fee_decimal'],
            ':available_slots' => $formData['available_slots_int'],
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
    <title>Add Service</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="narrow">
    <h1>Add New Service</h1>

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
            <label for="service_name">Service Name</label>
            <input type="text" id="service_name" name="service_name" maxlength="100" required
                   value="<?= e($formData['service_name']) ?>">
        </div>

        <div class="field">
            <label for="category">Category</label>
            <input type="text" id="category" name="category" maxlength="50" required
                   value="<?= e($formData['category']) ?>">
        </div>

        <div class="field">
            <label for="fee">Fee</label>
            <input type="number" id="fee" name="fee" min="0" step="0.01" required
                   value="<?= e($formData['fee']) ?>">
        </div>

        <div class="field">
            <label for="available_slots">Available Slots</label>
            <input type="number" id="available_slots" name="available_slots" min="0" step="1" required
                   value="<?= e($formData['available_slots']) ?>">
        </div>

        <div class="form-actions">
            <button type="submit">Save Service</button>
            <a href="index.php">Cancel</a>
        </div>
    </form>
</body>
</html>
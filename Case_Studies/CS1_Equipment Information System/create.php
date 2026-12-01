<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$formData = [
    'equipment_name'   => '',
    'brand'            => '',
    'storage_location' => '',
    'quantity'         => '',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$formData, $errors] = validateEquipmentInput($_POST);

    if (empty($errors)) {
        $sql = 'INSERT INTO equipment (equipment_name, brand, storage_location, quantity)
                VALUES (:equipment_name, :brand, :storage_location, :quantity)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':equipment_name'   => $formData['equipment_name'],
            ':brand'            => $formData['brand'],
            ':storage_location' => $formData['storage_location'],
            ':quantity'         => $formData['quantity_int'],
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
    <title>Add Equipment</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="narrow">
    <h1>Add New Equipment</h1>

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
            <label for="equipment_name">Equipment Name</label>
            <input type="text" id="equipment_name" name="equipment_name" maxlength="150" required
                   value="<?= e($formData['equipment_name']) ?>">
        </div>

        <div class="field">
            <label for="brand">Brand</label>
            <input type="text" id="brand" name="brand" maxlength="100" required
                   value="<?= e($formData['brand']) ?>">
        </div>

        <div class="field">
            <label for="storage_location">Storage Location</label>
            <input type="text" id="storage_location" name="storage_location" maxlength="50" required
                   value="<?= e($formData['storage_location']) ?>">
        </div>

        <div class="field">
            <label for="quantity">Quantity</label>
            <input type="number" id="quantity" name="quantity" min="0" step="1" required
                   value="<?= e($formData['quantity']) ?>">
        </div>

        <div class="form-actions">
            <button type="submit">Save Equipment</button>
            <a href="index.php">Cancel</a>
        </div>
    </form>
</body>
</html>
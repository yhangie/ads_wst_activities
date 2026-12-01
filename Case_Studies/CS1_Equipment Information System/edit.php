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

    $checkStmt = $pdo->prepare('SELECT id FROM equipment WHERE id = :id');
    $checkStmt->execute([':id' => $id]);
    if (!$checkStmt->fetch()) {
        header('Location: index.php');
        exit;
    }

    [$formData, $errors] = validateEquipmentInput($_POST);
    $formData['id'] = $id;

    if (empty($errors)) {
        $sql = 'UPDATE equipment
                SET equipment_name = :equipment_name,
                    brand = :brand,
                    storage_location = :storage_location,
                    quantity = :quantity
                WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':equipment_name'   => $formData['equipment_name'],
            ':brand'            => $formData['brand'],
            ':storage_location' => $formData['storage_location'],
            ':quantity'         => $formData['quantity_int'],
            ':id'               => $id,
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

    $stmt = $pdo->prepare('SELECT id, equipment_name, brand, storage_location, quantity FROM equipment WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $item = $stmt->fetch();

    if (!$item) {
        header('Location: index.php');
        exit;
    }

    $formData = [
        'id'               => $item['id'],
        'equipment_name'   => $item['equipment_name'],
        'brand'            => $item['brand'],
        'storage_location' => $item['storage_location'],
        'quantity'         => (string)$item['quantity'],
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Equipment #<?= e($formData['id']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="narrow">
    <h1>Edit Equipment #<?= e($formData['id']) ?></h1>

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
            <button type="submit">Update Equipment</button>
            <a href="index.php">Cancel</a>
        </div>
    </form>
</body>
</html>
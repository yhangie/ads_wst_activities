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

    $checkStmt = $pdo->prepare('SELECT id FROM services WHERE id = :id');
    $checkStmt->execute([':id' => $id]);
    if (!$checkStmt->fetch()) {
        header('Location: index.php');
        exit;
    }

    [$formData, $errors] = validateServiceInput($_POST);
    $formData['id'] = $id;

    if (empty($errors)) {
        $sql = 'UPDATE services
                SET service_name = :service_name,
                    category = :category,
                    fee = :fee,
                    available_slots = :available_slots
                WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':service_name'    => $formData['service_name'],
            ':category'        => $formData['category'],
            ':fee'             => $formData['fee_decimal'],
            ':available_slots' => $formData['available_slots_int'],
            ':id'              => $id,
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

    $stmt = $pdo->prepare('SELECT id, service_name, category, fee, available_slots FROM services WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();

    if (!$record) {
        header('Location: index.php');
        exit;
    }

    $formData = [
        'id'              => $record['id'],
        'service_name'    => $record['service_name'],
        'category'        => $record['category'],
        'fee'             => number_format((float)$record['fee'], 2, '.', ''),
        'available_slots' => (string)$record['available_slots'],
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Service #<?= e($formData['id']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="narrow">
    <h1>Edit Service #<?= e($formData['id']) ?></h1>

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
            <button type="submit">Update Service</button>
            <a href="index.php">Cancel</a>
        </div>
    </form>
</body>
</html>
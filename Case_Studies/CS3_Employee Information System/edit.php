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

    $checkStmt = $pdo->prepare('SELECT id FROM employees WHERE id = :id');
    $checkStmt->execute([':id' => $id]);
    if (!$checkStmt->fetch()) {
        header('Location: index.php');
        exit;
    }

    [$formData, $errors] = validateEmployeeInput($_POST);
    $formData['id'] = $id;

    if (empty($errors)) {
        $sql = 'UPDATE employees
                SET employee_number = :employee_number,
                    full_name = :full_name,
                    email = :email,
                    department = :department,
                    shift_number = :shift_number
                WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':employee_number' => $formData['employee_number'],
            ':full_name'       => $formData['full_name'],
            ':email'           => $formData['email'],
            ':department'      => $formData['department'],
            ':shift_number'    => $formData['shift_number_int'],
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

    $stmt = $pdo->prepare('SELECT id, employee_number, full_name, email, department, shift_number FROM employees WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();

    if (!$row) {
        header('Location: index.php');
        exit;
    }

    $formData = [
        'id'              => $row['id'],
        'employee_number' => $row['employee_number'],
        'full_name'       => $row['full_name'],
        'email'           => $row['email'],
        'department'      => $row['department'],
        'shift_number'    => (string)$row['shift_number'],
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Employee #<?= e($formData['id']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="narrow">
    <h1>Edit Employee #<?= e($formData['id']) ?></h1>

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
            <label for="employee_number">Employee Number</label>
            <input type="text" id="employee_number" name="employee_number" maxlength="30" required
                   value="<?= e($formData['employee_number']) ?>">
        </div>

        <div class="field">
            <label for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name" maxlength="100" required
                   value="<?= e($formData['full_name']) ?>">
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" maxlength="100" required
                   value="<?= e($formData['email']) ?>">
        </div>

        <div class="field">
            <label for="department">Department</label>
            <input type="text" id="department" name="department" maxlength="100" required
                   value="<?= e($formData['department']) ?>">
        </div>

        <div class="field">
            <label for="shift_number">Shift Number</label>
            <select id="shift_number" name="shift_number" required>
                <option value="1" <?= $formData['shift_number'] === '1' ? 'selected' : '' ?>>1</option>
                <option value="2" <?= $formData['shift_number'] === '2' ? 'selected' : '' ?>>2</option>
                <option value="3" <?= $formData['shift_number'] === '3' ? 'selected' : '' ?>>3</option>
                <option value="4" <?= $formData['shift_number'] === '4' ? 'selected' : '' ?>>4</option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit">Update Employee</button>
            <a href="index.php">Cancel</a>
        </div>
    </form>
</body>
</html>
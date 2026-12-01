<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);

    if ($id !== false && $id !== null) {
        $checkStmt = $pdo->prepare('SELECT id FROM registrations WHERE id = :id');
        $checkStmt->execute([':id' => $id]);

        if (!$checkStmt->fetch()) {
            header('Location: index.php');
            exit;
        }

        $stmt = $pdo->prepare('DELETE FROM registrations WHERE id = :id');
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

$stmt = $pdo->prepare('SELECT id, participant_name, activity_name FROM registrations WHERE id = :id');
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
    <title>Delete Registration #<?= e($row['id']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="narrow">
    <h1>Delete Registration</h1>

    <div class="warning">
        <p>Are you sure you want to permanently delete this registration record?</p>
        <p><strong>Participant Name:</strong> <?= e($row['participant_name']) ?></p>
        <p><strong>Activity Name:</strong> <?= e($row['activity_name']) ?></p>
    </div>

    <form method="POST" action="delete.php" class="form-actions">
        <input type="hidden" name="id" value="<?= e($row['id']) ?>">
        <button type="submit">Confirm Delete</button>
        <a href="index.php">Cancel</a>
    </form>
</body>

</html>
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

$stmt = $pdo->prepare('SELECT id, registration_number, participant_name, activity_name, event_period, status FROM registrations WHERE id = :id');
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
    <title>View Registration #<?= e($row['id']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="narrow">
    <h1>Registration Details</h1>

    <dl>
        <dt>ID</dt>
        <dd><?= e($row['id']) ?></dd>

        <dt>Registration Number</dt>
        <dd><?= e($row['registration_number']) ?></dd>

        <dt>Participant Name</dt>
        <dd><?= e($row['participant_name']) ?></dd>

        <dt>Activity Name</dt>
        <dd><?= e($row['activity_name']) ?></dd>

        <dt>Event Period</dt>
        <dd><?= e($row['event_period']) ?></dd>

        <dt>Status</dt>
        <dd><?= e($row['status']) ?></dd>
    </dl>

    <div class="links">
        <a href="index.php">&larr; Back</a>
        <a href="edit.php?id=<?= e($row['id']) ?>">Edit</a>
        <a href="delete.php?id=<?= e($row['id']) ?>">Delete</a>
    </div>
</body>
</html>
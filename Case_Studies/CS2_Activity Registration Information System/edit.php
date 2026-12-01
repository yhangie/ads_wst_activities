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

    $checkStmt = $pdo->prepare('SELECT id FROM registrations WHERE id = :id');
    $checkStmt->execute([':id' => $id]);
    if (!$checkStmt->fetch()) {
        header('Location: index.php');
        exit;
    }

    [$formData, $errors] = validateRegistrationInput($_POST);
    $formData['id'] = $id;

    if (empty($errors)) {
        $sql = 'UPDATE registrations
                SET registration_number = :registration_number,
                    participant_name = :participant_name,
                    activity_name = :activity_name,
                    event_period = :event_period,
                    status = :status
                WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':registration_number' => $formData['registration_number'],
            ':participant_name'    => $formData['participant_name'],
            ':activity_name'       => $formData['activity_name'],
            ':event_period'        => $formData['event_period'],
            ':status'              => $formData['status'],
            ':id'                  => $id,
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

    $stmt = $pdo->prepare('SELECT id, registration_number, participant_name, activity_name, event_period, status FROM registrations WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();

    if (!$row) {
        header('Location: index.php');
        exit;
    }

    $formData = [
        'id'                  => $row['id'],
        'registration_number' => $row['registration_number'],
        'participant_name'    => $row['participant_name'],
        'activity_name'       => $row['activity_name'],
        'event_period'        => $row['event_period'],
        'status'              => $row['status'],
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Registration #<?= e($formData['id']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="narrow">
    <h1>Edit Registration #<?= e($formData['id']) ?></h1>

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
            <label for="registration_number">Registration Number</label>
            <input type="text" id="registration_number" name="registration_number" maxlength="30" required
                   value="<?= e($formData['registration_number']) ?>">
        </div>

        <div class="field">
            <label for="participant_name">Participant Name</label>
            <input type="text" id="participant_name" name="participant_name" maxlength="100" required
                   value="<?= e($formData['participant_name']) ?>">
        </div>

        <div class="field">
            <label for="activity_name">Activity Name</label>
            <input type="text" id="activity_name" name="activity_name" maxlength="100" required
                   value="<?= e($formData['activity_name']) ?>">
        </div>

        <div class="field">
            <label for="event_period">Event Period</label>
            <input type="text" id="event_period" name="event_period" maxlength="50" required
                   value="<?= e($formData['event_period']) ?>">
        </div>

        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="Registered" <?= $formData['status'] === 'Registered' ? 'selected' : '' ?>>Registered</option>
                <option value="Withdrawn" <?= $formData['status'] === 'Withdrawn' ? 'selected' : '' ?>>Withdrawn</option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit">Update Registration</button>
            <a href="index.php">Cancel</a>
        </div>
    </form>
</body>
</html>
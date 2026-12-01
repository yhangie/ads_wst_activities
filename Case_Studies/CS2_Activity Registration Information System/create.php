<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$formData = [
    'registration_number' => '',
    'participant_name'    => '',
    'activity_name'       => '',
    'event_period'        => '',
    'status'              => 'Registered',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$formData, $errors] = validateRegistrationInput($_POST);

    if (empty($errors)) {
        $sql = 'INSERT INTO registrations (registration_number, participant_name, activity_name, event_period, status)
                VALUES (:registration_number, :participant_name, :activity_name, :event_period, :status)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':registration_number' => $formData['registration_number'],
            ':participant_name'    => $formData['participant_name'],
            ':activity_name'       => $formData['activity_name'],
            ':event_period'        => $formData['event_period'],
            ':status'              => $formData['status'],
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
    <title>Add Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="narrow">
    <h1>Add New Registration</h1>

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
            <button type="submit">Save Registration</button>
            <a href="index.php">Cancel</a>
        </div>
    </form>
</body>
</html>
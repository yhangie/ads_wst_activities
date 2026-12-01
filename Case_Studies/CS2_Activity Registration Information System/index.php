<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$stmt = $pdo->query('SELECT id, registration_number, participant_name, activity_name, event_period, status FROM registrations ORDER BY id ASC');
$registrations = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Activity Registrations</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="top-bar">
        <h1>Activity Registrations</h1>
        <a href="create.php">+ Add New Registration</a>
    </div>

    <?php if (count($registrations) === 0): ?>
        <p>No registration records found.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Registration Number</th>
                    <th>Participant Name</th>
                    <th>Activity Name</th>
                    <th>Event Period</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registrations as $row): ?>
                    <tr>
                        <td><?= e($row['id']) ?></td>
                        <td><?= e($row['registration_number']) ?></td>
                        <td><?= e($row['participant_name']) ?></td>
                        <td><?= e($row['activity_name']) ?></td>
                        <td><?= e($row['event_period']) ?></td>
                        <td><?= e($row['status']) ?></td>
                        <td class="actions">
                            <a href="view.php?id=<?= e($row['id']) ?>">View</a>
                            <a href="edit.php?id=<?= e($row['id']) ?>">Edit</a>
                            <a href="delete.php?id=<?= e($row['id']) ?>">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
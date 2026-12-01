<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$stmt = $pdo->query('SELECT id, service_name, category, fee, available_slots FROM services ORDER BY id ASC');
$services = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Service Directory</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="top-bar">
        <h1>Service Directory</h1>
        <a href="create.php">+ Add New Service</a>
    </div>

    <?php if (count($services) === 0): ?>
        <p>No service records found.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Service Name</th>
                    <th>Category</th>
                    <th>Fee</th>
                    <th>Available Slots</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($services as $record): ?>
                    <tr>
                        <td><?= e($record['id']) ?></td>
                        <td><?= e($record['service_name']) ?></td>
                        <td><?= e($record['category']) ?></td>
                        <td><?= e(number_format((float)$record['fee'], 2)) ?></td>
                        <td><?= e($record['available_slots']) ?></td>
                        <td class="actions">
                            <a href="view.php?id=<?= e($record['id']) ?>">View</a>
                            <a href="edit.php?id=<?= e($record['id']) ?>">Edit</a>
                            <a href="delete.php?id=<?= e($record['id']) ?>">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
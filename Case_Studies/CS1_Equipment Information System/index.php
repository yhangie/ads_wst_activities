<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$stmt = $pdo->query('SELECT id, equipment_name, brand, storage_location, quantity FROM equipment ORDER BY id ASC');
$items = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Equipment Inventory</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="top-bar">
        <h1>Equipment Inventory</h1>
        <a href="create.php">+ Add New Equipment</a>
    </div>

    <?php if (count($items) === 0): ?>
        <p>No equipment records found.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Equipment Name</th>
                    <th>Brand</th>
                    <th>Storage Location</th>
                    <th>Quantity</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= e($item['id']) ?></td>
                        <td><?= e($item['equipment_name']) ?></td>
                        <td><?= e($item['brand']) ?></td>
                        <td><?= e($item['storage_location']) ?></td>
                        <td><?= e($item['quantity']) ?></td>
                        <td class="actions">
                            <a href="view.php?id=<?= e($item['id']) ?>">View</a>
                            <a href="edit.php?id=<?= e($item['id']) ?>">Edit</a>
                            <a href="delete.php?id=<?= e($item['id']) ?>">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
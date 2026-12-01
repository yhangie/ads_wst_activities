<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$stmt = $pdo->query('SELECT id, customer_name, vehicle_plate, rental_start, return_date FROM rentals ORDER BY id ASC');
$rentals = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vehicle Rentals</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="top-bar">
        <h1>Vehicle Rentals</h1>
        <a href="create.php">+ Add New Rental</a>
    </div>

    <?php if (count($rentals) === 0): ?>
        <p>No rental records found.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer Name</th>
                    <th>Vehicle Plate</th>
                    <th>Rental Start</th>
                    <th>Return Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rentals as $row): ?>
                    <tr>
                        <td><?= e($row['id']) ?></td>
                        <td><?= e($row['customer_name']) ?></td>
                        <td><?= e($row['vehicle_plate']) ?></td>
                        <td><?= e($row['rental_start']) ?></td>
                        <td><?= e($row['return_date']) ?></td>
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
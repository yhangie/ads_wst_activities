<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$stmt = $pdo->query('SELECT id, employee_number, full_name, email, department, shift_number FROM employees ORDER BY id ASC');
$employees = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Directory</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="top-bar">
        <h1>Employee Directory</h1>
        <a href="create.php">+ Add New Employee</a>
    </div>

    <?php if (count($employees) === 0): ?>
        <p>No employee records found.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Employee Number</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>Shift Number</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($employees as $row): ?>
                    <tr>
                        <td><?= e($row['id']) ?></td>
                        <td><?= e($row['employee_number']) ?></td>
                        <td><?= e($row['full_name']) ?></td>
                        <td><?= e($row['email']) ?></td>
                        <td><?= e($row['department']) ?></td>
                        <td><?= e($row['shift_number']) ?></td>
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
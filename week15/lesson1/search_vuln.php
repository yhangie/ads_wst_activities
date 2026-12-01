<?php
require_once __DIR__ . '/includes/db.php';

$q = $_GET['q'] ?? '';
$rows = [];

if ($q !== '') {
    // ❌ FAULTY LINE: String-concatenated SQL lets user input break out of the string literal
    $sql = "SELECT id, title, email, category, body, created_at FROM posts WHERE title LIKE '%$q%' ORDER BY id DESC";
    $stmt = $pdo->query($sql);
    $rows = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task 1A — Vulnerable Search</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <h1>Search Posts (Vulnerable)</h1>

    <form method="GET" action="">
        <div class="field">
            <label for="q">Search by Title</label>
            <input type="text" id="q" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Enter title keyword...">
        </div>
        <button type="submit">Search</button>
    </form>

    <?php if ($q !== ''): ?>
        <p>Showing <strong><?= count($rows) ?></strong> result(s) for query: <code><?= htmlspecialchars($q) ?></code></p>
        <?php if ($rows): ?>
            <table border="1" cellpadding="6" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?= (int) $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['title']) ?></td>
                            <td><?= htmlspecialchars($row['category']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No matching rows found.</p>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>
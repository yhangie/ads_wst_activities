<?php
require_once __DIR__ . '/../lesson1/includes/db.php';

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $author = trim($_POST['author'] ?? '');
    $body   = trim($_POST['body'] ?? '');

    if ($author !== '' && $body !== '') {
        $stmt = $pdo->prepare('INSERT INTO comments (author, body) VALUES (:author, :body)');
        $stmt->execute([
            'author' => $author,
            'body'   => $body,
        ]);
        header('Location: comments_safe.php');
        exit;
    }
}

$comments = $pdo->query('SELECT id, author, body, created_at FROM comments ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task 1B — Stored XSS Closed</title>
    <link rel="stylesheet" href="../lesson1/assets/style.css">
</head>
<body>
<main class="container">
    <h1>Comments (Escaped with e())</h1>

    <form method="POST" action="">
        <div class="field">
            <label for="author">Name</label>
            <input type="text" id="author" name="author" required>
        </div>
        <div class="field">
            <label for="body">Comment</label>
            <textarea id="body" name="body" required></textarea>
        </div>
        <button type="submit">Post Comment</button>
    </form>

    <h2>All Comments</h2>
    <?php foreach ($comments as $row): ?>
        <article class="field">
            <strong><?= e($row['author']) ?></strong>
            <!-- ✅ SAFE: Escaped as plain HTML text -->
            <div><?= e($row['body']) ?></div>
        </article>
    <?php endforeach; ?>
</main>
</body>
</html>
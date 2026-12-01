<?php
require_once __DIR__ . '/../lesson1/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $author = trim($_POST['author'] ?? '');
    $body   = trim($_POST['body'] ?? '');

    if ($author !== '' && $body !== '') {
        $stmt = $pdo->prepare('INSERT INTO comments (author, body) VALUES (:author, :body)');
        $stmt->execute([
            'author' => $author,
            'body'   => $body,
        ]);
        header('Location: comments_vuln.php');
        exit;
    }
}

$comments = $pdo->query('SELECT id, author, body, created_at FROM comments ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task 1A — Stored XSS (Vulnerable)</title>
    <link rel="stylesheet" href="../lesson1/assets/style.css">
</head>
<body>
<main class="container">
    <h1>Comments (Vulnerable)</h1>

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
            <strong><?= $row['author'] ?></strong>
            <!-- ❌ VULNERABLE: Raw unescaped output allows stored XSS for all visitors -->
            <div><?= $row['body'] ?></div>
        </article>
    <?php endforeach; ?>
</main>
</body>
</html>
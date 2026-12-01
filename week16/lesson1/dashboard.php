<?php
require 'session_init.php';
require 'db.php';

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];

// Handle creating a new note
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($title !== '' && $content !== '') {
        $insert = $pdo->prepare('INSERT INTO notes (user_id, title, content) VALUES (?, ?, ?)');
        $insert->execute([$userId, $title, $content]);
        header('Location: dashboard.php');
        exit;
    }
}

// Fetch only the logged-in user's notes
$stmt = $pdo->prepare('SELECT id, title, created_at FROM notes WHERE user_id = ? ORDER BY id DESC');
$stmt->execute([$userId]);
$notes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard — Week 16</title>
</head>
<body>
    <h1>Welcome, <?= htmlspecialchars($_SESSION['email']) ?></h1>
    <p>Current Session ID: <code><?= htmlspecialchars(session_id()) ?></code></p>
    <p><a href="logout.php">Log Out</a></p>

    <hr>
    <h2>Create a Private Note</h2>
    <form method="POST" action="dashboard.php">
        <label>Title:<br><input type="text" name="title" required></label><br><br>
        <label>Content:<br><textarea name="content" rows="4" cols="40" required></textarea></label><br><br>
        <button type="submit">Save Note</button>
    </form>

    <hr>
    <h2>Your Notes</h2>
    <?php if (empty($notes)): ?>
        <p>No notes yet.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($notes as $note): ?>
                <li>
                    <a href="view_note.php?id=<?= (int)$note['id'] ?>">
                        <?= htmlspecialchars($note['title']) ?> (ID: <?= (int)$note['id'] ?>)
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>
</html>
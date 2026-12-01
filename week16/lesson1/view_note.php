<?php
require 'session_init.php';
require 'db.php';

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$noteId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$noteId) {
    http_response_code(404);
    exit('Not Found');
}

// --- BEFORE (VULNERABLE TO IDOR — uncomment only to capture Task 2 before-state) ---
// $stmt = $pdo->prepare('SELECT id, user_id, title, content FROM notes WHERE id = ?');
// $stmt->execute([$noteId]);

// --- AFTER (FIXED — enforces owner in WHERE clause) ---
$stmt = $pdo->prepare('SELECT id, user_id, title, content FROM notes WHERE id = ? AND user_id = ?');
$stmt->execute([$noteId, $_SESSION['user_id']]);

$note = $stmt->fetch();

if (!$note) {
    http_response_code(404);
    exit('Not Found');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($note['title']) ?></title>
</head>
<body>
    <h1><?= htmlspecialchars($note['title']) ?></h1>
    <p><?= nl2br(htmlspecialchars($note['content'])) ?></p>
    <p><a href="dashboard.php">Back to Dashboard</a></p>
</body>
</html>
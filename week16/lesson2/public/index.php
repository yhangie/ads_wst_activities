<?php
require __DIR__ . '/headers.php';

session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => isset($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$cfg = require __DIR__ . '/../config.php';
$dsn = "mysql:host={$cfg['host']};dbname={$cfg['db']};charset={$cfg['charset']}";
$pdo = new PDO($dsn, $cfg['user'], $cfg['pass'], [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
]);

$action  = $_GET['action'] ?? (isset($_SESSION['user_id']) ? 'dashboard' : 'login');
$error   = '';
$message = '';

// --- LOGIN ---
if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT id, password_hash FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']    = $user['id'];
        $_SESSION['email']      = $email;
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        header('Location: index.php?action=dashboard');
        exit;
    }
    $error = 'Invalid email or password.';
}

// --- LOGOUT ---
if ($action === 'logout') {
    $_SESSION = [];
    session_destroy();
    header('Location: index.php?action=login');
    exit;
}

// --- TASK 1: STATE-CHANGING ACTION (Change Account Email) ---
// --- TASK 1: STATE-CHANGING ACTION (Change Account Email) ---
if ($action === 'change_email' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php?action=login');
        exit;
    }

    // Commented out for Task 1 "Before" test:
    // $token = $_POST['csrf_token'] ?? '';
    // if (!hash_equals($_SESSION['csrf_token'], $token)) {
    //     http_response_code(403);
    //     exit('403 Forbidden — Invalid or missing CSRF token.');
    // }

    $newEmail = trim($_POST['email'] ?? '');
    if (filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
        $stmt = $pdo->prepare('UPDATE users SET email = ? WHERE id = ?');
        $stmt->execute([$newEmail, $_SESSION['user_id']]);
        $_SESSION['email'] = $newEmail;
        $message = 'Email updated successfully.';
        $action  = 'dashboard';
    } else {
        $error  = 'Invalid email address.';
        $action = 'dashboard';
    }

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Week 16 — Lesson 2 Hardening</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php if ($action === 'dashboard' && isset($_SESSION['user_id'])): ?>
    <h1>Account Settings</h1>
    <p>Logged in as: <strong><?= htmlspecialchars($_SESSION['email']) ?></strong></p>

    <?php if ($message): ?><p class="success"><?= htmlspecialchars($message) ?></p><?php endif; ?>
    <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>

    <form method="POST" action="index.php?action=change_email">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
        <label>New Email: <input type="email" name="email" required></label>
        <button type="submit">Update Email</button>
    </form>

    <p><a href="index.php?action=logout">Log Out</a></p>

<?php else: ?>
    <h1>Log In</h1>
    <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>

    <form method="POST" action="index.php?action=login">
        <label>Email: <input type="email" name="email" required></label><br><br>
        <label>Password: <input type="password" name="password" required></label><br><br>
        <button type="submit">Log In</button>
    </form>
<?php endif; ?>

</body>
</html>

<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

session_start();
require __DIR__ . '/db.php';

function findUserByEmail(PDO $pdo, string $email): ?array
{
    $stmt = $pdo->prepare(
        'SELECT id, email, password_hash FROM users WHERE email = ? LIMIT 1'
    );
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    return $user ?: null;
}

$email = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Invalid email or password.';
    } else {
        $foundUser = findUserByEmail($pdo, $email);

        if ($foundUser && password_verify($password, $foundUser['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$foundUser['id'];
            $_SESSION['user_email'] = $foundUser['email'];

            header('Location: students.php');
            exit;
        }

        $error = 'Invalid email or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>

    <?php if ($error !== ''): ?>
        <p><?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <label for="email">Email:</label>
        <input
            type="email"
            id="email"
            name="email"
            value="<?= htmlspecialchars($email, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
        >

        <label for="password">Password:</label>
        <input
            type="password"
            id="password"
            name="password"
        >

        <button type="submit">Login</button>
    </form>
</body>
</html>
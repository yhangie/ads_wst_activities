<?php
require 'session_init.php';
require 'db.php';

$error = '';
// Valid bcrypt hash used when email does not exist so timing matches real checks
$dummyHash = '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT id, password_hash, failed_attempts FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        if ($user['failed_attempts'] >= 3) {
            sleep(min((int)$user['failed_attempts'], 10));
        }

        if (password_verify($password, $user['password_hash'])) {
            $reset = $pdo->prepare('UPDATE users SET failed_attempts = 0, last_failed_at = NULL WHERE id = ?');
            $reset->execute([$user['id']]);

            // Comment this line out ONLY during Task 3(a) Fixation test, then restore it
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email']   = $email;

            header('Location: dashboard.php');
            exit;
        } else {
            $fail = $pdo->prepare('UPDATE users SET failed_attempts = failed_attempts + 1, last_failed_at = NOW() WHERE id = ?');
            $fail->execute([$user['id']]);
            $error = 'Invalid email or password.';
        }
    } else {
        password_verify($password, $dummyHash);
        $error = 'Invalid email or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login — Week 16</title>
</head>
<body>
    <h1>Log In</h1>
    <?php if (isset($_GET['registered'])): ?>
        <p style="color: green;">Registration successful. Please log in.</p>
    <?php endif; ?>
    <?php if ($error): ?>
        <p style="color: red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <label>Email: <input type="email" name="email" required></label><br><br>
        <label>Password: <input type="password" name="password" required></label><br><br>
        <button type="submit">Log In</button>
    </form>
    <p><a href="register.php">Need an account? Register</a></p>
</body>
</html>
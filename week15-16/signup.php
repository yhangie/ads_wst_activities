<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

$errors = [];
$success = false;
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || strlen($username) < 3) {
        $errors[] = 'Username must be at least 3 characters.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = getPdo()->prepare(
                'INSERT INTO users (username, email, password_hash) VALUES (:username, :email, :password_hash)'
            );
            $stmt->execute([
                ':username'      => $username,
                ':email'         => $email,
                ':password_hash' => $hash,
            ]);
            $success = true;
        } catch (PDOException $e) {
            if ((int) $e->errorInfo[1] === 1062) {
                $errors[] = 'That username or email is already registered.';
            } else {
                $errors[] = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Task 2 — Secure Signup</title>
  <style>
    body { font-family: system-ui, sans-serif; max-width: 460px; margin: 2rem auto; padding: 0 1rem; }
    label { display: block; margin-top: 0.75rem; font-weight: 600; }
    input { width: 100%; padding: 0.5rem; margin-top: 0.25rem; box-sizing: border-box; }
    button { margin-top: 1rem; padding: 0.6rem 1.1rem; background: #2563eb; color: #fff; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; }
    .alert-err { background: #fee2e2; color: #991b1b; padding: 0.75rem; border-radius: 6px; margin-bottom: 1rem; }
    .alert-ok { background: #dcfce7; color: #166534; padding: 0.75rem; border-radius: 6px; margin-bottom: 1rem; }
  </style>
</head>
<body>
  <h1>Create Account</h1>

  <?php if (!empty($errors)): ?>
    <div class="alert-err">
      <?php foreach ($errors as $err): ?>
        <div><?= e($err) ?></div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <?php if ($success): ?>
    <div class="alert-ok">
      Account created with <code>password_hash()</code>! <a href="login.php">Log in now &rarr;</a>
    </div>
  <?php endif; ?>

  <form method="POST" action="signup.php">
    <label for="username">Username</label>
    <input id="username" name="username" type="text" value="<?= e($username) ?>" required />

    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="<?= e($email) ?>" required />

    <label for="password">Password (min 8 chars)</label>
    <input id="password" name="password" type="password" required />

    <button type="submit">Sign Up</button>
  </form>

  <p>Already registered? <a href="login.php">Log in</a></p>
</body>
</html>
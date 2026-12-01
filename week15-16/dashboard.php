<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$statusMessage = null;
$isError = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedToken = (string) ($_POST['csrf_token'] ?? '');
    $sessionToken = (string) ($_SESSION['csrf_token'] ?? '');

    // Constant-time comparison prevents timing attacks
    if ($submittedToken === '' || !hash_equals($sessionToken, $submittedToken)) {
        http_response_code(403);
        $statusMessage = '403 Forbidden: Missing or invalid CSRF token. Request rejected.';
        $isError = true;
    } else {
        $bio = trim((string) ($_POST['bio'] ?? ''));
        $stmt = getPdo()->prepare('UPDATE users SET bio = :bio WHERE id = :id');
        $stmt->execute([
            ':bio' => $bio,
            ':id'  => $_SESSION['user_id'],
        ]);
        $statusMessage = 'Profile bio updated securely (CSRF token verified with hash_equals).';
    }
}

$userStmt = getPdo()->prepare('SELECT username, email, bio FROM users WHERE id = :id');
$userStmt->execute([':id' => $_SESSION['user_id']]);
$currentUser = $userStmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Task 3 — CSRF Protected Dashboard</title>
  <style>
    body { font-family: system-ui, sans-serif; max-width: 640px; margin: 2rem auto; padding: 0 1rem; color: #1e293b; }
    .card { border: 1px solid #cbd5e1; border-radius: 8px; padding: 1.25rem; margin-bottom: 1.25rem; background: #fff; }
    input[type="text"] { width: 100%; padding: 0.5rem; margin: 0.4rem 0 0.8rem; box-sizing: border-box; }
    button { padding: 0.55rem 1rem; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; color: #fff; }
    .btn-primary { background: #16a34a; }
    .btn-danger { background: #dc2626; }
    .alert-ok { background: #dcfce7; color: #166534; padding: 0.75rem; border-radius: 6px; margin-bottom: 1rem; }
    .alert-err { background: #fee2e2; color: #991b1b; padding: 0.75rem; border-radius: 6px; margin-bottom: 1rem; }
  </style>
</head>
<body>
  <h1>Welcome, <?= e((string) $currentUser['username']) ?></h1>
  <p>Current Bio: <strong><?= e((string) ($currentUser['bio'] ?: '(none set)')) ?></strong> | <a href="logout.php">Log out</a></p>

  <?php if ($statusMessage !== null): ?>
    <div class="<?= $isError ? 'alert-err' : 'alert-ok' ?>">
      <?= e($statusMessage) ?>
    </div>
  <?php endif; ?>

  <!-- 1. Legitimate Form WITH Hidden CSRF Token -->
  <div class="card">
    <h2>Update Bio (Valid CSRF Token Included)</h2>
    <form method="POST" action="dashboard.php">
      <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>" />
      <label for="bio">New Bio:</label>
      <input id="bio" name="bio" type="text" value="<?= e((string) $currentUser['bio']) ?>" required />
      <button type="submit" class="btn-primary">Save Bio (With Token)</button>
    </form>
  </div>

  <!-- 2. Simulated Cross-Site Forgery Form WITHOUT CSRF Token -->
  <div class="card">
    <h2>Simulate Forged Request (Missing CSRF Token)</h2>
    <p>Submitting this form omits <code>csrf_token</code> to prove the server rejects unauthenticated cross-site POSTs:</p>
    <form method="POST" action="dashboard.php">
      <input type="hidden" name="bio" value="Hacked via CSRF!" />
      <button type="submit" class="btn-danger">Submit Without CSRF Token</button>
    </form>
  </div>
</body>
</html>
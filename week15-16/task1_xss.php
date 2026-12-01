<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

$msg = $_GET['msg'] ?? 'hi';
$mode = $_GET['mode'] ?? 'fixed'; // Switch ?mode=vulnerable vs ?mode=fixed
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Task 1 — Break Then Fix Reflected XSS</title>
  <style>
    body { font-family: system-ui, sans-serif; max-width: 720px; margin: 2rem auto; padding: 0 1rem; color: #1e293b; }
    .box { border: 1px solid #cbd5e1; border-radius: 8px; padding: 1rem; margin: 1rem 0; background: #f8fafc; }
    .danger { border-left: 5px solid #dc2626; background: #fef2f2; }
    .safe { border-left: 5px solid #16a34a; background: #f0fdf4; }
    a.btn { display: inline-block; margin-right: 0.5rem; padding: 0.45rem 0.85rem; border-radius: 6px; text-decoration: none; font-weight: 600; background: #2563eb; color: #fff; }
  </style>
</head>
<body>
  <h1>Task 1 — Reflected XSS Demo</h1>

  <p>
    <a class="btn" href="?msg=%3Cb%3Ehi%3C%2Fb%3E&amp;mode=vulnerable">1. Test Vulnerable Mode (vulnerable)</a>
    <a class="btn" href="?msg=%3Cb%3Ehi%3C%2Fb%3E&amp;mode=fixed">2. Test Fixed Mode (fixed)</a>
  </p>

  <?php if ($mode === 'vulnerable'): ?>
    <div class="box danger">
      <strong>VULNERABLE OUTPUT (Raw <code>echo $_GET['msg']</code> — HTML renders!):</strong>
      <p>Message: <?php echo $msg; ?></p>
    </div>
  <?php else: ?>
    <div class="box safe">
      <strong>FIXED OUTPUT (Wrapped in <code>htmlspecialchars(..., ENT_QUOTES, 'UTF-8')</code> — tags show as text):</strong>
      <p>Message: <?= e($msg) ?></p>
    </div>
  <?php endif; ?>
</body>
</html>
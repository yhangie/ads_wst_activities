<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

require __DIR__ . '/db.php';

$email = 'yang@week10.test';
$plainPassword = 'Password123!';
$hash = password_hash($plainPassword, PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    'INSERT INTO users (email, password_hash)
     VALUES (?, ?)
     ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash)'
);
$stmt->execute([$email, $hash]);

echo "User ready: {$email}" . PHP_EOL;
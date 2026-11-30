<?php
require_once __DIR__ . '/../db.php';

function sendUnauthorized(string $message = 'Invalid or missing API key.'): never
{
    http_response_code(401);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'ok' => false,
        'error' => $message,
    ]);
    exit;
}

$authHeader = $_SERVER['HTTP_AUTHORIZATION']
    ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
    ?? '';

if ($authHeader === '' && function_exists('getallheaders')) {
    $headers = array_change_key_case(getallheaders(), CASE_LOWER);
    $authHeader = $headers['authorization'] ?? '';
}

if (!preg_match('/^Bearer\s+(\S+)$/i', trim($authHeader), $matches)) {
    sendUnauthorized('Missing Bearer token.');
}

$providedKey = $matches[1];

try {
    $stmt = $pdo->prepare(
        'SELECT api_key
         FROM api_keys
         WHERE api_key = :api_key AND revoked_at IS NULL
         LIMIT 1'
    );
    $stmt->execute([':api_key' => $providedKey]);
    $row = $stmt->fetch();

    if (!$row || !hash_equals($row['api_key'], $providedKey)) {
        sendUnauthorized('Invalid or revoked API key.');
    }
} catch (Throwable $e) {
    sendUnauthorized('Authentication check failed.');
}
<?php
// C:\xampp2\htdocs\ads-wst\week12\api\messages.php

ini_set('display_errors', '0');
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/guard.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed.']);
    exit;
}

$since = filter_input(INPUT_GET, 'since', FILTER_VALIDATE_INT);
$since = ($since === false || $since === null || $since < 0) ? 0 : $since;

try {
    $stmt = $pdo->prepare(
        'SELECT id, body, created_at FROM messages WHERE id > :since ORDER BY id ASC'
    );
    $stmt->execute([':since' => $since]);
    $messages = $stmt->fetchAll();

    $maxStmt = $pdo->query('SELECT COALESCE(MAX(id), 0) AS newest_id FROM messages');
    $newestId = (int) ($maxStmt->fetch()['newest_id'] ?? $since);

    http_response_code(200);
    echo json_encode([
        'since'     => $since,
        'newest_id' => $newestId,
        'messages'  => $messages,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to load messages.']);
}
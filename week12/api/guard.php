<?php
// C:\xampp2\htdocs\ads-wst\week12\api\guard.php

ini_set('display_errors', '0');
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../db.php';

function extractApiKey(): ?string
{
    $headers = function_exists('getallheaders') ? getallheaders() : [];
    $normalized = [];
    foreach ($headers as $k => $v) {
        $normalized[strtolower($k)] = $v;
    }

    $authHeader = $normalized['authorization']
        ?? $_SERVER['HTTP_AUTHORIZATION']
        ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
        ?? '';

    if (preg_match('/^\s*Bearer\s+(.+)\s*$/i', (string) $authHeader, $matches)) {
        return trim($matches[1]);
    }

    $xApiKey = $normalized['x-api-key'] ?? $_SERVER['HTTP_X_API_KEY'] ?? '';
    if (trim((string) $xApiKey) !== '') {
        return trim((string) $xApiKey);
    }

    return null;
}

$providedKey = extractApiKey();

if ($providedKey === null || $providedKey === '') {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized: API key required.']);
    exit;
}

try {
    $stmt = $pdo->prepare('SELECT api_key FROM api_keys');
    $stmt->execute();
    $rows = $stmt->fetchAll();

    $valid = false;
    foreach ($rows as $row) {
        if (isset($row['api_key']) && hash_equals((string) $row['api_key'], $providedKey)) {
            $valid = true;
            break;
        }
    }

    if (!$valid) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized: Invalid API key.']);
        exit;
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Authentication check failed.']);
    exit;
}
<?php
// require_once __DIR__ . '/guard.php'; // Enabled in Task 4 as the first line

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../db.php'; // Adjust path if your db.php sits elsewhere

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
    if ($method === 'GET') {
        $stmt = $pdo->query('SELECT id, name, email FROM students ORDER BY id DESC');
        $students = $stmt->fetchAll();

        echo json_encode([
            'ok' => true,
            'data' => $students,
        ]);
        exit;
    }

    if ($method === 'POST') {
        $rawBody = file_get_contents('php://input');
        $payload = json_decode($rawBody, true);

        // Support both JSON payloads and form-encoded POST requests
        $name = trim((string)($payload['name'] ?? $_POST['name'] ?? ''));
        $email = trim((string)($payload['email'] ?? $_POST['email'] ?? ''));

        if ($name === '' || $email === '') {
            http_response_code(400);
            echo json_encode([
                'ok' => false,
                'error' => 'Both name and email are required.',
            ]);
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(422);
            echo json_encode([
                'ok' => false,
                'error' => 'Please provide a valid email address.',
            ]);
            exit;
        }

        $stmt = $pdo->prepare('INSERT INTO students (name, email) VALUES (:name, :email)');
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
        ]);

        $newId = (int)$pdo->lastInsertId();

        http_response_code(201);
        echo json_encode([
            'ok' => true,
            'id' => $newId,
            'data' => [
                'id' => $newId,
                'name' => $name,
                'email' => $email,
            ],
        ]);
        exit;
    }

    http_response_code(405);
    echo json_encode([
        'ok' => false,
        'error' => 'Method not allowed.',
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => 'Database error while processing request.',
    ]);
}
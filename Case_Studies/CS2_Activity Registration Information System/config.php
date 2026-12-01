<?php
declare(strict_types=1);

$dbHost = '127.0.0.1';
$dbName = 'activity_registration_db';
$dbUser = 'root';
$dbPass = '';
$dbCharset = 'utf8mb4';

$dsn = "mysql:host={$dbHost};dbname={$dbName};charset={$dbCharset}";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, $options);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Database connection failed.');
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function validateRegistrationInput(array $post): array
{
    $data = [
        'registration_number' => trim((string) ($post['registration_number'] ?? '')),
        'participant_name' => trim((string) ($post['participant_name'] ?? '')),
        'activity_name' => trim((string) ($post['activity_name'] ?? '')),
        'event_period' => trim((string) ($post['event_period'] ?? '')),
        'status' => trim((string) ($post['status'] ?? '')),
    ];

    $errors = [];

    if ($data['registration_number'] === '') {
        $errors[] = 'Registration number is required.';
    } elseif (mb_strlen($data['registration_number']) > 30) {
        $errors[] = 'Registration number must not exceed 30 characters.';
    }

    if ($data['participant_name'] === '') {
        $errors[] = 'Participant name is required.';
    } elseif (mb_strlen($data['participant_name']) > 100) {
        $errors[] = 'Participant name must not exceed 100 characters.';
    }

    if ($data['activity_name'] === '') {
        $errors[] = 'Activity name is required.';
    } elseif (mb_strlen($data['activity_name']) > 100) {
        $errors[] = 'Activity name must not exceed 100 characters.';
    }

    if ($data['event_period'] === '') {
        $errors[] = 'Event period is required.';
    } elseif (mb_strlen($data['event_period']) > 50) {
        $errors[] = 'Event period must not exceed 50 characters.';
    }

    if (!in_array($data['status'], ['Registered', 'Withdrawn'], true)) {
        $errors[] = 'Status must be Registered or Withdrawn.';
    }

    return [$data, $errors];
}

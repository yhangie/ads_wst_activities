<?php
declare(strict_types=1);

$dbHost = '127.0.0.1';
$dbName = 'vehicle_rental_db';
$dbUser = 'root';
$dbPass = '';
$dbCharset = 'utf8mb4';

$dsn = "mysql:host={$dbHost};dbname={$dbName};charset={$dbCharset}";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, $options);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Database connection failed: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}

function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function parseStrictDate(string $value): ?DateTimeImmutable
{
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
        return null;
    }

    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    $lastErrors = DateTimeImmutable::getLastErrors();

    if ($date === false) {
        return null;
    }

    if ($lastErrors !== false && ($lastErrors['warning_count'] > 0 || $lastErrors['error_count'] > 0)) {
        return null;
    }

    return $date->format('Y-m-d') === $value ? $date : null;
}

function validateRentalInput(array $post): array
{
    $data = [
        'customer_name' => trim((string)($post['customer_name'] ?? '')),
        'vehicle_plate' => trim((string)($post['vehicle_plate'] ?? '')),
        'rental_start'  => trim((string)($post['rental_start'] ?? '')),
        'return_date'   => trim((string)($post['return_date'] ?? '')),
    ];

    $errors = [];

    if ($data['customer_name'] === '') {
        $errors[] = 'Customer name is required.';
    } elseif (mb_strlen($data['customer_name']) > 100) {
        $errors[] = 'Customer name must not exceed 100 characters.';
    }

    if ($data['vehicle_plate'] === '') {
        $errors[] = 'Vehicle plate number is required.';
    } elseif (mb_strlen($data['vehicle_plate']) > 20) {
        $errors[] = 'Vehicle plate number must not exceed 20 characters.';
    }

    $startDate = null;
    $endDate = null;

    if ($data['rental_start'] === '') {
        $errors[] = 'Rental start date is required.';
    } else {
        $startDate = parseStrictDate($data['rental_start']);
        if ($startDate === null) {
            $errors[] = 'Rental start date must be a valid calendar date in YYYY-MM-DD format.';
        }
    }

    if ($data['return_date'] === '') {
        $errors[] = 'Return date is required.';
    } else {
        $endDate = parseStrictDate($data['return_date']);
        if ($endDate === null) {
            $errors[] = 'Return date must be a valid calendar date in YYYY-MM-DD format.';
        }
    }

    if ($startDate !== null && $endDate !== null && $endDate <= $startDate) {
        $errors[] = 'Return date must be later than the rental start date.';
    }

    return [$data, $errors];
}
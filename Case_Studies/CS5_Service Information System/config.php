<?php
declare(strict_types=1);

$dbHost = '127.0.0.1';
$dbName = 'service_db';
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

function validateServiceInput(array $post): array
{
    $data = [
        'service_name'    => trim((string)($post['service_name'] ?? '')),
        'category'        => trim((string)($post['category'] ?? '')),
        'fee'             => trim((string)($post['fee'] ?? '')),
        'available_slots' => trim((string)($post['available_slots'] ?? '')),
    ];

    $errors = [];

    if ($data['service_name'] === '') {
        $errors[] = 'Service name is required.';
    } elseif (mb_strlen($data['service_name']) > 100) {
        $errors[] = 'Service name must not exceed 100 characters.';
    }

    if ($data['category'] === '') {
        $errors[] = 'Category is required.';
    } elseif (mb_strlen($data['category']) > 50) {
        $errors[] = 'Category must not exceed 50 characters.';
    }

    if ($data['fee'] === '') {
        $errors[] = 'Fee is required.';
    } elseif (!preg_match('/^\d+(?:\.\d{1,2})?$/', $data['fee'])) {
        $errors[] = 'Fee must be 0 or greater with at most two decimal places.';
    } else {
        $feeFloat = filter_var($data['fee'], FILTER_VALIDATE_FLOAT);
        if ($feeFloat === false || $feeFloat < 0 || $feeFloat > 99999999.99) {
            $errors[] = 'Fee is out of valid range.';
        } else {
            $data['fee_decimal'] = number_format($feeFloat, 2, '.', '');
        }
    }

    if ($data['available_slots'] === '') {
        $errors[] = 'Available slots is required.';
    } elseif (!preg_match('/^\d+$/', $data['available_slots'])) {
        $errors[] = 'Available slots must be a whole number (0 or greater) with no decimals.';
    } else {
        $slotsInt = filter_var($data['available_slots'], FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 0],
        ]);
        if ($slotsInt === false) {
            $errors[] = 'Available slots is out of valid integer range.';
        } else {
            $data['available_slots_int'] = $slotsInt;
        }
    }

    return [$data, $errors];
}
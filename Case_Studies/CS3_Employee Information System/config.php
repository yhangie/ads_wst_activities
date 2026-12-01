<?php
declare(strict_types=1);

$dbHost = '127.0.0.1';
$dbName = 'employee_db';$dbUser = 'root';
$dbPass = '';$dbCharset = 'utf8mb4';

$dsn = "mysql:host={$dbHost};dbname={$dbName};charset={$dbCharset}";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn,$dbUser, $dbPass,$options);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Database connection failed: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}

function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function validateEmployeeInput(array $post): array
{
    $allowedShifts = ['1', '2', '3', '4'];

    $data = [
        'employee_number' => trim((string)($post['employee_number'] ?? '')),
        'full_name'       => trim((string)($post['full_name'] ?? '')),
        'email'           => trim((string)($post['email'] ?? '')),
        'department'      => trim((string)($post['department'] ?? '')),
        'shift_number'    => trim((string)($post['shift_number'] ?? '')),
    ];

    $errors = [];

    if ($data['employee_number'] === '') {$errors[] = 'Employee number is required.';
    } elseif (mb_strlen($data['employee_number']) > 30) {$errors[] = 'Employee number must not exceed 30 characters.';
    }

    if ($data['full_name'] === '') {$errors[] = 'Full name is required.';
    } elseif (mb_strlen($data['full_name']) > 100) {$errors[] = 'Full name must not exceed 100 characters.';
    }

    if ($data['email'] === '') {$errors[] = 'Email is required.';
    } elseif (mb_strlen($data['email']) > 100) {$errors[] = 'Email must not exceed 100 characters.';
    } elseif (filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {$errors[] = 'Please enter a valid email address.';
    }

    if ($data['department'] === '') {$errors[] = 'Department is required.';
    } elseif (mb_strlen($data['department']) > 100) {$errors[] = 'Department must not exceed 100 characters.';
    }

    if (!in_array($data['shift_number'], $allowedShifts, true)) {$errors[] = 'Shift number must be 1, 2, 3, or 4.';
    } else {
        $data['shift_number_int'] = (int)$data['shift_number'];
    }

    return [$data,$errors];
}
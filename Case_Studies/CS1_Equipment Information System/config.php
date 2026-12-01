<?php
declare(strict_types=1);

$dbHost = '127.0.0.1';
$dbName = 'equipment_db';$dbUser = 'root';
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

function validateEquipmentInput(array $post): array
{
    $data = [
        'equipment_name'   => trim((string)($post['equipment_name'] ?? '')),
        'brand'            => trim((string)($post['brand'] ?? '')),
        'storage_location' => trim((string)($post['storage_location'] ?? '')),
        'quantity'         => trim((string)($post['quantity'] ?? '')),
    ];

    $errors = [];

    if ($data['equipment_name'] === '') {$errors[] = 'Equipment name is required.';
    } elseif (mb_strlen($data['equipment_name']) > 150) {$errors[] = 'Equipment name must not exceed 150 characters.';
    }

    if ($data['brand'] === '') {$errors[] = 'Brand is required.';
    } elseif (mb_strlen($data['brand']) > 100) {$errors[] = 'Brand must not exceed 100 characters.';
    }

    if ($data['storage_location'] === '') {$errors[] = 'Storage location is required.';
    } elseif (mb_strlen($data['storage_location']) > 50) {$errors[] = 'Storage location must not exceed 50 characters.';
    }

    if ($data['quantity'] === '') {$errors[] = 'Quantity is required.';
    } elseif (!preg_match('/^\d+$/', $data['quantity'])) {$errors[] = 'Quantity must be a whole number (0 or greater) with no decimals.';
    } else {
        $validatedQty = filter_var($data['quantity'], FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 0],
        ]);
        if ($validatedQty === false) {$errors[] = 'Quantity is out of valid integer range.';
        } else {
            $data['quantity_int'] =$validatedQty;
        }
    }

    return [$data,$errors];
}
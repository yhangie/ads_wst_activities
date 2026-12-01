<?php
// C:\xampp2\htdocs\ads-wst\week12\api\student.php

ini_set('display_errors', '0');
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/guard.php';

// Match the column names set in api/students.php
$idCol    = 'id';
$nameCol  = 'full_name';
$emailCol = 'email';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Valid positive integer id is required.']);
    exit;
}

try {
    $sql = "SELECT `$idCol` AS id, `$nameCol` AS name, `$emailCol` AS email
            FROM `students`
            WHERE `$idCol` = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    $student = $stmt->fetch();

    if (!$student) {
        http_response_code(404);
        echo json_encode(['error' => "Student with ID $id not found."]);
        exit;
    }

    http_response_code(200);
    echo json_encode($student);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error while fetching student.']);
}
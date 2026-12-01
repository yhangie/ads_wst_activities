<?php
// C:\xampp2\htdocs\ads-wst\week12\api\students.php

// Task 3c: Prevent PHP warnings/notices from corrupting JSON responses
ini_set('display_errors', '0');
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/guard.php';

/**
 * Adjust these to match your exact columns in `week9.students`
 * (e.g., 'full_name', 'student_name', 'email', etc.).
 */
$idCol    = 'id';
$nameCol  = 'full_name';
$emailCol = 'email';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    try {
        $page    = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
        $perPage = filter_input(INPUT_GET, 'per_page', FILTER_VALIDATE_INT);

        $page    = ($page === false || $page === null || $page < 1) ? 1 : $page;
        $perPage = ($perPage === false || $perPage === null || $perPage < 1) ? 10 : $perPage;

        // Clamp per_page to a maximum of 100
        if ($perPage > 100) {
            $perPage = 100;
        }

        $countStmt = $pdo->query('SELECT COUNT(*) AS total FROM `students`');
        $total = (int) ($countStmt->fetch()['total'] ?? 0);
        $totalPages = $total > 0 ? (int) ceil($total / $perPage) : 1;

        $offset = ($page - 1) * $perPage;

        // Deterministic ORDER BY prevents rows shifting or repeating across pages
        $sql = "SELECT `$idCol` AS id, `$nameCol` AS name, `$emailCol` AS email
                FROM `students`
                ORDER BY `$idCol` ASC
                LIMIT :limit OFFSET :offset";

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll();

        http_response_code(200);
        echo json_encode([
            'data'        => $rows,
            'page'        => $page,
            'per_page'    => $perPage,
            'total'       => $total,
            'total_pages' => $totalPages,
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to load students.']);
    }
    exit;
}

if ($method === 'POST') {
    $raw   = file_get_contents('php://input');
    $input = json_decode($raw, true);

    if (!is_array($input)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid JSON payload.']);
        exit;
    }

    $name  = trim((string) ($input['name'] ?? ''));
    $email = trim((string) ($input['email'] ?? ''));

    // Task 3a: Missing name -> 400 + JSON error
    if ($name === '') {
        http_response_code(400);
        echo json_encode(['error' => 'Name is required.']);
        exit;
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['error' => 'A valid email is required.']);
        exit;
    }

    try {
        $sql = "INSERT INTO `students` (`$nameCol`, `$emailCol`) VALUES (:name, :email)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name'  => $name,
            ':email' => $email,
        ]);

        $newId = (int) $pdo->lastInsertId();

        http_response_code(201);
        echo json_encode([
            'id'    => $newId,
            'name'  => $name,
            'email' => $email,
        ]);
    } catch (PDOException $e) {
        // Task 3b: Catch SQLSTATE 23000 (duplicate entry / constraint violation)
        if ($e->getCode() === '23000') {
            http_response_code(409);
            echo json_encode(['error' => 'A student with that email already exists.']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Database error while creating student.']);
        }
    }
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed.']);
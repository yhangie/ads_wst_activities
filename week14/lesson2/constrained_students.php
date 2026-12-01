<?php
declare(strict_types=1);

function getPaginatedStudents(PDO $pdo, int $page = 1, int $perPage = 10): array
{
    $perPage = max(1, min(100, $perPage));
    $totalRows = (int) $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
    $totalPages = max(1, (int) ceil($totalRows / $perPage));
    $page = max(1, min($page, $totalPages));
    $offset = ($page - 1) * $perPage;

    $sql = 'SELECT id, student_number, full_name, email, course_code, year_level, created_at
            FROM students
            ORDER BY id ASC
            LIMIT :limit OFFSET :offset';

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    return [
        'rows'       => $stmt->fetchAll(PDO::FETCH_ASSOC),
        'page'       => $page,
        'perPage'    => $perPage,
        'totalRows'  => $totalRows,
        'totalPages' => $totalPages,
    ];
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
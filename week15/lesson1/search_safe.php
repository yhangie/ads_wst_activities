<?php
require_once __DIR__ . '/includes/db.php';

$q = $_GET['q'] ?? '';
$results = [];

if ($q !== '') {
    // ✅ FIXED: Parameterized placeholder separates SQL structure from data
    $sql = "SELECT id, title, category, email FROM posts WHERE title LIKE :search";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['search' => '%' . $q . '%']);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!-- Same HTML form and list output as above -->
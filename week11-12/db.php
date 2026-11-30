<?php
$dsn = 'mysql:host=127.0.0.1;dbname=wst_demo;charset=utf8mb4';
$dbUser = 'root';
$dbPass = '';

$pdo = new PDO($dsn, $dbUser, $dbPass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
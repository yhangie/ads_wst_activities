<?php
$dsn = "mysql:host=127.0.0.1;dbname=wst_demo;charset=utf8mb4";
$dbUser = "root";
$dbPass = "";

$pdo = new PDO($dsn, $dbUser, $dbPass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($name !== "" && $email !== "") {
        $stmt = $pdo->prepare("INSERT INTO students (name, email) VALUES (:name, :email)");
        $stmt->execute([
            ":name" => $name,
            ":email" => $email,
        ]);
        $message = "Saved student record.";
    } else {
        $message = "Please fill in both name and email.";
    }
}

$students = $pdo->query("SELECT id, name, email FROM students ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students — WST Demo</title>
</head>
<body>
    <h1>Add Student</h1>

    <?php if ($message !== ""): ?>
        <p><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <div>
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>
        </div>
        <div>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
        </div>
        <button type="submit">Save Student</button>
    </form>

    <h2>Registered Students</h2>
    <ul>
        <?php foreach ($students as $student): ?>
            <li><?php echo htmlspecialchars($student["name"], ENT_QUOTES, 'UTF-8'); ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
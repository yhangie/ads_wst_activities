<?php
$rawName = $_POST["username"] ?? "";
$cleanName = trim($rawName);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Greeting</title>
</head>
<body>
    <?php if ($cleanName === ""): ?>
        <h1>Please enter your name first!</h1>
        <p><a href="contact.html">Go back to the form</a></p>
    <?php else: ?>
        <h1>Hello, <?php echo htmlspecialchars($cleanName, ENT_QUOTES, 'UTF-8'); ?>!</h1>
        <p><a href="contact.html">Back</a></p>
    <?php endif; ?>
</body>
</html>
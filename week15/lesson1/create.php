<?php
require 'db.php';

$allowedCategories = ['general', 'announcement', 'tutorial', 'support'];
$errors = [];
$old = [
    'title'    => '',
    'email'    => '',
    'category' => '',
    'body'     => '',
];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Capture and trim inputs
    $old['title']    = trim($_POST['title'] ?? '');
    $old['email']    = trim($_POST['email'] ?? '');
    $old['category'] = $_POST['category'] ?? '';
    $old['body']     = trim($_POST['body'] ?? '');

    // 2. Required field checks
    if ($old['title'] === '') {
        $errors['title'] = 'Title is required.';
    }
    if ($old['body'] === '') {
        $errors['body'] = 'Body content is required.';
    } elseif (mb_strlen($old['body']) > 500) {
        // 3. Length limit check
        $errors['body'] = 'Body must not exceed 500 characters.';
    }

    // 4. Email format check
    if ($old['email'] === '') {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // 5. Strict allow-list check for dropdown
    if (!in_array($old['category'], $allowedCategories, true)) {
        $errors['category'] = 'Invalid category selected.';
    }

    // 6. Write to DB ONLY when $errors is completely empty
    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "INSERT INTO posts (title, email, category, body) VALUES (:title, :email, :category, :body)"
        );
        $stmt->execute([
            'title'    => $old['title'],
            'email'    => $old['email'],
            'category' => $old['category'],
            'body'     => $old['body'],
        ]);
        $success = true;
        $old = ['title' => '', 'email' => '', 'category' => '', 'body' => '']; // Reset sticky values
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Validated Form</title></head>
<body>
    <?php if ($success): ?>
        <p style="color: green;">Record saved successfully!</p>
    <?php endif; ?>

    <form method="POST" novalidate>
        <div>
            <label>Title:</label><br>
            <input type="text" name="title" value="<?= htmlspecialchars($old['title']) ?>">
            <small style="color:red;"><?= $errors['title'] ?? '' ?></small>
        </div>

        <div>
            <label>Email:</label><br>
            <input type="email" name="email" value="<?= htmlspecialchars($old['email']) ?>">
            <small style="color:red;"><?= $errors['email'] ?? '' ?></small>
        </div>

        <div>
            <label>Category:</label><br>
            <select name="category">
                <option value="">-- Choose Category --</option>
                <?php foreach ($allowedCategories as $cat): ?>
                    <option value="<?= $cat ?>" <?= $old['category'] === $cat ? 'selected' : '' ?>>
                        <?= ucfirst($cat) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <small style="color:red;"><?= $errors['category'] ?? '' ?></small>
        </div>

        <div>
            <label>Body (max 500 chars):</label><br>
            <textarea name="body"><?= htmlspecialchars($old['body']) ?></textarea>
            <small style="color:red;"><?= $errors['body'] ?? '' ?></small>
        </div>

        <button type="submit">Submit</button>
    </form>
</body>
</html>
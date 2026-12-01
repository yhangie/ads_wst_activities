<?php
// 1. STORAGE DIRECTORY: Outside C:\xampp2\htdocs\ so no URL can reach uploaded files
$uploadDir = dirname(__DIR__, 4) . '/secure_uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0750, true);
}

$errors = [];
$successMessage = '';

// Strict MIME-to-extension allow-list (never trust $_FILES['attachment']['type'])
$allowedMimeTypes = [
    'image/jpeg'      => 'jpg',
    'image/png'       => 'png',
    'application/pdf' => 'pdf',
];

// 2. SIZE CAP: Maximum allowed file size in bytes (2 MB)
$maxFileSize = 2 * 1024 * 1024;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['attachment'])) {
    $file = $_FILES['attachment'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Upload failed with PHP error code: ' . (int) $file['error'];
    } elseif ($file['size'] > $maxFileSize) {
        // 2. FILE SIZE CHECK: Reject files larger than $maxFileSize
        $errors[] = 'File is too large. Maximum allowed size is 2 MB.';
    } else {
        // 3. REAL MIME TYPE CHECK: Inspect file magic bytes via finfo_file()
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $detectedMime = $finfo->file($file['tmp_name']);

        if ($detectedMime === false || !array_key_exists($detectedMime, $allowedMimeTypes)) {
            $errors[] = 'Invalid file type detected (' . htmlspecialchars((string) $detectedMime) . '). Only JPG, PNG, and PDF are allowed.';
        } else {
            // 4. RENAME FILE: Ignore user's $_FILES['name'] and generate a random filename
            $extension = $allowedMimeTypes[$detectedMime];
            $safeFilename = bin2hex(random_bytes(16)) . '.' . $extension;
            $targetPath = $uploadDir . $safeFilename;

            if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                $successMessage = 'Uploaded safely as ' . htmlspecialchars($safeFilename) . ' (outside document root).';
            } else {
                $errors[] = 'Could not move the uploaded file to the destination folder.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task 3 — Secure File Upload</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <h1>Secure File Upload</h1>

    <?php foreach ($errors as $error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <?php if ($successMessage !== ''): ?>
        <p class="success"><?= $successMessage ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="field">
            <label for="attachment">Choose file (JPG, PNG, or PDF — max 2 MB):</label>
            <input type="file" id="attachment" name="attachment" required>
        </div>
        <button type="submit">Upload</button>
    </form>
</body>
</html>
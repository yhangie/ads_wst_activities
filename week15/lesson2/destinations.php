<?php
$val = $_GET['v'] ?? 'default';

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function safeHref(?string $url): string
{
    $trimmed = trim((string) $url);
    $scheme  = strtolower((string) parse_url($trimmed, PHP_URL_SCHEME));

    // Allow only relative URLs (no scheme) or http/https
    if ($scheme !== '' && !in_array($scheme, ['http', 'https'], true)) {
        return '#';
    }

    return e($trimmed);
}

$jsSafeVal = json_encode(
    $val,
    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task 2 — Four Destinations, Four Escapes</title>
</head>
<body>
    <form method="GET">
        <input type="text" name="v" value="<?= e($val) ?>">
        <button type="submit">Test</button>
    </form>

    <!-- 1. Paragraph body: e() / htmlspecialchars(..., ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') -->
    <p id="para"><?= e($val) ?></p>

    <!-- 2. Quoted attribute: e() / htmlspecialchars(..., ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') -->
    <input id="attr" type="text" value="<?= e($val) ?>">

    <!-- 3. href attribute: scheme allow-list (http/https/relative) + e() -->
    <a id="link" href="<?= safeHref($val) ?>">Visit Link</a>

    <!-- 4. Inside <script> block as a JS string: json_encode with JSON_HEX_* flags -->
    <script>
        const userValue = <?= $jsSafeVal ?>;
        document.getElementById('para').insertAdjacentText('beforeend', ' | JS sees: ' + userValue);
    </script>
</body>
</html>
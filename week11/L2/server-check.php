<?php
// A private diagnostic. Not linked from anywhere, and removed when done.
$SECRET = "akoakoakoangbagyo";

if (($_GET["k"] ?? "") !== $SECRET) {
  http_response_code(404);          // look exactly like a page that isn't there
  exit;
}

$facts = [
  "PHP version"      => PHP_VERSION,
  "Server software"  => $_SERVER["SERVER_SOFTWARE"] ?? "(unknown)",
  "Document root"    => $_SERVER["DOCUMENT_ROOT"],
  "This file"        => __FILE__,
  "php.ini in force" => php_ini_loaded_file(),
  "error_log"        => ini_get("error_log") ?: "(server default)",
  "display_errors"   => ini_get("display_errors") ?: "off",
  "upload / post"    => ini_get("upload_max_filesize") . " / " . ini_get("post_max_size"),
  "memory / time"    => ini_get("memory_limit") . " / " . ini_get("max_execution_time") . "s",
  "timezone"        => date_default_timezone_get() . "  (" . date("Y-m-d H:i") . ")",
  "pdo_mysql"       => extension_loaded("pdo_mysql") ? "yes" : "NO",
];

echo "<table>";
foreach ($facts as $label => $value) {
  echo "<tr><th>" . htmlspecialchars($label) . "</th>"
     . "<td>" . htmlspecialchars((string)$value) . "</td></tr>";
}
echo "</table>";

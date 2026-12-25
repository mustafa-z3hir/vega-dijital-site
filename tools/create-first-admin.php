<?php
/**
 * One-time CLI helper to create the first SUPER_ADMIN account.
 * Run from the command line only (never expose this over HTTP):
 *
 *   php tools/create-first-admin.php <username> <password>
 *
 * This replaces the old web-accessible create_admin.php, which shipped
 * with a hardcoded username/password and no authentication — anyone who
 * found the URL could create an admin account. Delete or move this file
 * after you've created your first admin.
 */

if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit("This script can only be run from the command line.\n");
}

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';

$username = $argv[1] ?? null;
$password = $argv[2] ?? null;

if (!$username || !$password) {
    fwrite(STDERR, "Usage: php tools/create-first-admin.php <username> <password>\n");
    exit(1);
}

if (strlen($password) < 8) {
    fwrite(STDERR, "Password must be at least 8 characters.\n");
    exit(1);
}

$hash = password_hash($password, PASSWORD_BCRYPT);
$role = 'SUPER_ADMIN';

$stmt = $conn->prepare("INSERT INTO admins (username, password_hash, role) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $hash, $role);

if ($stmt->execute()) {
    echo "Admin '$username' created successfully.\n";
} else {
    fwrite(STDERR, "Failed to create admin: " . $stmt->error . "\n");
    exit(1);
}

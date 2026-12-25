<?php


require_once '../includes/auth.php';
require_once '../includes/db.php';

$ip = $_POST['ip'] ?? '';
$reason = $_POST['reason'] ?? 'Admin Ban';

if (!$ip) {
    exit;
}

$stmt = $conn->prepare("
    INSERT INTO bans
    (
        ip,
        reason,
        banned_until
    )
    VALUES
    (
        ?,
        ?,
        DATE_ADD(NOW(), INTERVAL 30 DAY)
    )
");

$stmt->bind_param(
    "ss",
    $ip,
    $reason
);

$stmt->execute();

echo "OK";
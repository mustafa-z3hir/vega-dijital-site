<?php

require_once '../includes/auth.php';
require_once '../includes/db.php';

$ip = $_POST['ip'] ?? '';

$stmt = $conn->prepare("
    DELETE FROM bans
    WHERE ip = ?
");

$stmt->bind_param(
    "s",
    $ip
);

$stmt->execute();

echo "OK";
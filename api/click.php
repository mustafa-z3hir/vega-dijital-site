<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/rate_limit.php';
require_once '../includes/security.php';
require_once '../includes/maintenance.php';

if (isBlockedUserAgent()) {
    http_response_code(403);
    exit;
}

if (isBanned($conn)) {
    http_response_code(403);
    exit;
}

rateLimit($conn);

$data = json_decode(file_get_contents('php://input'), true) ?? [];
$element = $data['text'] ?? 'Unknown';
$page = $data['page'] ?? '';

$stmt = $conn->prepare("INSERT INTO clicks (element_name, page) VALUES (?, ?)");
$stmt->bind_param('ss', $element, $page);
$stmt->execute();

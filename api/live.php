<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

header('Content-Type: application/json; charset=utf-8');

$result = $conn->query("
    SELECT COUNT(*) AS active
    FROM visitors
    WHERE last_visit >= DATE_SUB(NOW(), INTERVAL 5 MINUTE)
")->fetch_assoc();

echo json_encode(['success' => true, 'active_visitors' => (int) $result['active']]);

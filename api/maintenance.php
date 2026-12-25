<?php
require_once '../includes/db.php';

header('Content-Type: application/json; charset=utf-8');

$row = $conn->query("SELECT maintenance_mode, maintenance_message FROM settings WHERE id = 1 LIMIT 1")->fetch_assoc();

echo json_encode([
    'maintenance_mode' => (bool) ($row['maintenance_mode'] ?? 0),
    'message' => $row['maintenance_message'] ?? '',
]);

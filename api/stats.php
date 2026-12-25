<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

header('Content-Type: application/json; charset=utf-8');

$stats = [
    'visitors' => (int) $conn->query("SELECT COUNT(*) t FROM visitors")->fetch_assoc()['t'],
    'page_views' => (int) $conn->query("SELECT COUNT(*) t FROM page_views")->fetch_assoc()['t'],
    'clicks' => (int) $conn->query("SELECT COUNT(*) t FROM clicks")->fetch_assoc()['t'],
    'active_bans' => (int) $conn->query("SELECT COUNT(*) t FROM bans WHERE banned_until > NOW()")->fetch_assoc()['t'],
];

echo json_encode(['success' => true, 'data' => $stats]);

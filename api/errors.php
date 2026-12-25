<?php
require_once '../includes/db.php';

header('Content-Type: application/json; charset=utf-8');

$data = json_decode(file_get_contents('php://input'), true) ?? [];
$code = (int) ($data['code'] ?? 0);
$page = substr((string) ($data['page'] ?? ''), 0, 255);
$ip = $_SERVER['REMOTE_ADDR'] ?? '';

if ($code < 100 || $code > 599) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Geçersiz hata kodu']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO error_logs (error_code, page, ip) VALUES (?, ?, ?)");
$stmt->bind_param('iss', $code, $page, $ip);
$stmt->execute();

echo json_encode(['success' => true]);

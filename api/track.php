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

$ip = $_SERVER['REMOTE_ADDR'] ?? '';
$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
$page = $data['page'] ?? '';
$duration = (int)($data['duration'] ?? 0);
$screen = $data['screen'] ?? '';
$referrer = $data['referrer'] ?? '';
$sessionId = session_id();

$stmt = $conn->prepare("INSERT INTO visitors (ip, user_agent, screen_resolution, referrer, session_id, first_visit, last_visit) VALUES (?, ?, ?, ?, ?, NOW(), NOW())");
$stmt->bind_param('sssss', $ip, $userAgent, $screen, $referrer, $sessionId);
$stmt->execute();

$visitorId = $conn->insert_id;

$stmt = $conn->prepare("INSERT INTO page_views (visitor_id, page, time_spent) VALUES (?, ?, ?)");
$stmt->bind_param('isi', $visitorId, $page, $duration);
$stmt->execute();

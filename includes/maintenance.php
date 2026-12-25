<?php
if (!isset($conn)) {
    require_once __DIR__ . '/db.php';
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$stmt = $conn->query("SELECT maintenance_mode, maintenance_message FROM settings WHERE id = 1 LIMIT 1");
$settings = $stmt ? $stmt->fetch_assoc() : [];

$isMaintenanceEnabled = !empty($settings['maintenance_mode']);
$isAdminRequest = isset($_SESSION['admin_id']) || str_contains($_SERVER['REQUEST_URI'] ?? '', '/admin/') || str_contains($_SERVER['REQUEST_URI'] ?? '', '/api/');

if ($isMaintenanceEnabled && !$isAdminRequest) {
    http_response_code(503);
    $title = 'Site Bakımda';
    $message = htmlspecialchars($settings['maintenance_message'] ?? 'Site geçici olarak bakımda. Lütfen daha sonra tekrar deneyin.');
    echo '<!DOCTYPE html><html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>' . $title . '</title><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"><style>body{margin:0;min-height:100vh;background:#061228;color:#f2f7ff;font-family:Inter,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;display:flex;align-items:center;justify-content:center;padding:24px} .maintenance-card{max-width:680px;width:100%;border-radius:32px;background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.12);backdrop-filter:blur(16px);padding:40px;box-shadow:0 35px 120px rgba(0,0,0,.22)} .maintenance-card h1{font-size:3rem;line-height:1.05;margin-bottom:1rem;color:#fff} .maintenance-card p{font-size:1.1rem;line-height:1.85;color:#d8e4ff;margin-bottom:1.3rem} .maintenance-card small{display:block;color:#9bb2d3;margin-top:1rem} .badge-status{display:inline-block;padding:.7rem 1.1rem;font-size:.9rem;font-weight:700;border-radius:999px;background:#0dcaf0;color:#061228;margin-bottom:1.5rem}</style></head><body><div class="maintenance-card"><span class="badge-status">Bakım Modu</span><h1>' . $title . '</h1><p>' . $message . '</p><small>Sayfa şu anda geçici bakım nedeniyle kapalıdır. Birkaç dakika içinde tekrar kontrol edin.</small></div></body></html>';
    exit;
}

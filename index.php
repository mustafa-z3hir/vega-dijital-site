<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/maintenance.php';

$homepage = __DIR__ . '/home.html';
if (!is_file($homepage)) {
    http_response_code(500);
    echo 'Ana sayfa bulunamadı.';
    exit;
}

header('Content-Type: text/html; charset=utf-8');
readfile($homepage);
exit;

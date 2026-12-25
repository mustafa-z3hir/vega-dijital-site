<?php
require_once '../includes/auth.php';

if (($_SESSION['role'] ?? '') !== 'SUPER_ADMIN') {
    http_response_code(403);
    die('Yetkiniz yok.');
}

$backupDir = realpath(__DIR__ . '/../backups');
$file = basename($_GET['file'] ?? '');
$path = $backupDir . '/' . $file;

if ($file === '' || !str_ends_with($file, '.sql') || !is_file($path)) {
    http_response_code(404);
    die('Dosya bulunamadı.');
}

header('Content-Type: application/sql');
header('Content-Disposition: attachment; filename="' . $file . '"');
header('Content-Length: ' . filesize($path));
readfile($path);
exit;

<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/maintenance.php';

$file = $_GET['file'] ?? '';
$file = str_replace(['..', '\\', '//'], '', $file);
$path = realpath(__DIR__ . '/' . ltrim($file, '/'));
$root = realpath(__DIR__);

if (!$path || strpos($path, $root) !== 0 || !is_file($path)) {
    http_response_code(404);
    if (is_file(__DIR__ . '/404.html')) {
        readfile(__DIR__ . '/404.html');
    }
    exit;
}

$mime = mime_content_type($path) ?: 'text/html';
header('Content-Type: ' . $mime);
readfile($path);
exit;

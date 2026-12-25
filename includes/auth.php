<?php

require_once 'config.php';

if (!isset($_SESSION['admin_id'])) {
    $isAjax = false;
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        $isAjax = true;
    }
    if (strpos(strtolower($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json') !== false) {
        $isAjax = true;
    }

    if ($isAjax) {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'unauthorized']);
        exit;
    }

    header("Location: ../admin/login.php?unauthorized=1");
    exit;
}
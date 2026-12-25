<?php

require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("
    SELECT * FROM admins
    WHERE username=?
    ");

    $stmt->bind_param("s",$username);
    $stmt->execute();

    $user = $stmt->get_result()->fetch_assoc();

    if(
        $user &&
        password_verify(
            $password,
            $user['password_hash']
        )
    ){

        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $action = 'Giriş başarılı - IP: ' . $ip . ' - UA: ' . $userAgent;
        $logStmt = $conn->prepare("INSERT INTO admin_logs (admin_id, action, created_at) VALUES (?, ?, NOW())");
        $logStmt->bind_param('is', $user['id'], $action);
        $logStmt->execute();

        header("Location: ../admin/dashboard.php");
        exit;
    }

    // Log failed attempt (do not reveal existence of usernames)
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $actionFail = 'Başarısız giriş denemesi - kullanıcı: ' . $username . ' - IP: ' . $ip;
    $failStmt = $conn->prepare("INSERT INTO admin_logs (action, created_at) VALUES (?, NOW())");
    $failStmt->bind_param('s', $actionFail);
    $failStmt->execute();

    header("Location: ../admin/login.php?error=1");
    exit;
}

header("Location: ../admin/login.php");
exit;
<?php
require_once '../includes/config.php';
require_once '../includes/db.php';

// Only allow POST from admin UI
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Method not allowed';
    exit;
}

$siteEmail = 'info@vegadijital.com';
$row = $conn->query("SELECT site_email FROM settings WHERE id = 1 LIMIT 1")->fetch_assoc();
if (!empty($row['site_email'])) $siteEmail = $row['site_email'];

$mailTo = $siteEmail;
$mailSubject = 'Test E-postası - Vega';
$body = "Bu bir test e-postasıdır.\nZaman: " . date('Y-m-d H:i:s') . "\n";

$headers = "From: " . (SMTP_FROM) . "\r\n" .
    "Reply-To: " . (SMTP_FROM) . "\r\n" .
    "Content-Type: text/plain; charset=utf-8\r\n";

$sent = false;
$error = '';

try {
    if (defined('SMTP_ENABLED') && SMTP_ENABLED && file_exists(__DIR__ . '/../vendor/autoload.php')) {
        require_once __DIR__ . '/../vendor/autoload.php';
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        $mail->CharSet = 'UTF-8';
        $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
        $mail->addAddress($mailTo);
        $mail->Subject = $mailSubject;
        $mail->Body = $body;
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->Port = SMTP_PORT;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USER;
        $mail->Password = SMTP_PASS;
        $mail->SMTPSecure = 'tls';
        $mail->send();
        $sent = true;
    } else {
        $sent = @mail($mailTo, $mailSubject, $body, $headers);
    }
} catch (Exception $e) {
    $error = $e->getMessage();
}

// Log result
$logDir = __DIR__ . '/../logs';
if (!is_dir($logDir)) @mkdir($logDir, 0755, true);
$logFile = $logDir . '/mail.log';
$now = date('Y-m-d H:i:s');
$mailLog = "[$now] TEST TO: $mailTo | RESULT: " . ($sent ? 'SENT' : 'FAILED') . ($error ? ' | ERR: '.$error : '') . "\n";
@file_put_contents($logFile, $mailLog, FILE_APPEND | LOCK_EX);

// Redirect back to settings with status
if ($sent) {
    header('Location: ../admin/settings.php?test=ok');
} else {
    header('Location: ../admin/settings.php?test=fail');
}
exit;

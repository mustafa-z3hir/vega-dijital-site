<?php

require_once '../includes/db.php';
require_once '../includes/config.php';
require_once '../includes/rate_limit.php';

// Accept POST requests only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$company = trim($_POST['company'] ?? '');
$message = trim($_POST['message'] ?? '');
$kvkk = isset($_POST['kvkk']) ? 1 : 0;
// honeypot field to trap bots
$honeypot = trim($_POST['hp'] ?? '');

// basic rate limit for contact posts
rateLimit($conn, 10, 60);

if ($honeypot !== '') {
    // treat as spam silently
    if (strpos(strtolower($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json') !== false) {
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => 'Mesaj alındı']);
        exit;
    }
    header('Location: ../iletisim/index.html?sent=1');
    exit;
}

if (!$name || !$email || !$message || !$kvkk) {
    // If request expects JSON (AJAX), return JSON
    if (strpos(strtolower($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json') !== false) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Eksik alanlar veya KVKK onayı gerekli.']);
        exit;
    }

    header('Location: ../iletisim/index.html?sent=0');
    exit;
}

// Insert into database
$stmt = $conn->prepare("INSERT INTO contact_forms (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
$subject = $company ?: 'İletişim Formu';
$stmt->bind_param('sssss', $name, $email, $phone, $subject, $message);
$stmt->execute();

// send email to site email from settings or fallback
$siteEmail = 'info@vegadijital.com';
$row = $conn->query("SELECT site_email FROM settings WHERE id = 1 LIMIT 1")->fetch_assoc();
if (!empty($row['site_email'])) $siteEmail = $row['site_email'];

$mailTo = $siteEmail;
$mailSubject = "Yeni iletişim formu: " . ($subject ?: 'Yeni Mesaj');
$body = "Yeni iletişim formu gönderildi:\n\n";
$body .= "İsim: " . $name . "\n";
$body .= "E-posta: " . $email . "\n";
$body .= "Telefon: " . $phone . "\n";
$body .= "Şirket: " . $company . "\n\n";
$body .= "Mesaj:\n" . $message . "\n\n";
$body .= "IP: " . ($_SERVER['REMOTE_ADDR'] ?? '') . "\n";
$body .= "User-Agent: " . ($_SERVER['HTTP_USER_AGENT'] ?? '') . "\n";

$headers = "From: " . ($siteEmail) . "\r\n" .
    "Reply-To: " . $email . "\r\n" .
    "Content-Type: text/plain; charset=utf-8\r\n";

// Attempt to send mail via PHPMailer if available and SMTP enabled, otherwise try mail()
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
    } else {
        @mail($mailTo, $mailSubject, $body, $headers);
    }
} catch (Exception $e) {
    // ignore send errors but keep submission
}

// Log mail attempt to logs/mail.log for debugging
$logDir = __DIR__ . '/../logs';
if (!is_dir($logDir)) @mkdir($logDir, 0755, true);
$logFile = $logDir . '/mail.log';
$now = date('Y-m-d H:i:s');
$mailLog = "[$now] To: $mailTo | Subject: $mailSubject | From: $siteEmail";
if (isset($mail) && !empty($mail) && method_exists($mail, 'ErrorInfo')) {
    $sentOk = empty($mail->ErrorInfo);
    $mailLog .= $sentOk ? " | SENT" : " | ERROR: " . $mail->ErrorInfo;
} else {
    // We can't be sure of mail() success; just note attempt
    $mailLog .= " | ATTEMPTED_MAIL_FUNCTION";
}
$mailLog .= "\n";
@file_put_contents($logFile, $mailLog, FILE_APPEND | LOCK_EX);

// Redirect back with success flag for non-AJAX
if (strpos(strtolower($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json') !== false) {
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'message' => 'Mesaj alındı']);
    exit;
}

header('Location: ../iletisim/index.html?sent=1');
exit;

<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=contact_forms_' . date('Ymd_His') . '.csv');

$out = fopen('php://output', 'w');
fputcsv($out, ['id','name','email','phone','subject','message','status','created_at']);

$res = $conn->query("SELECT * FROM contact_forms ORDER BY id DESC");
while ($row = $res->fetch_assoc()) {
    fputcsv($out, [
        $row['id'],
        $row['name'],
        $row['email'],
        $row['phone'],
        $row['subject'],
        $row['message'],
        $row['status'] ?? '',
        $row['created_at']
    ]);
}

fclose($out);
exit;

<?php

function rateLimit($conn, $limit = 100, $seconds = 60)
{
    $ip = $_SERVER['REMOTE_ADDR'];

    $stmt = $conn->prepare("
        SELECT COUNT(*) AS total
        FROM requests
        WHERE ip = ?
        AND created_at >= DATE_SUB(NOW(), INTERVAL ? SECOND)
    ");

    $stmt->bind_param("si", $ip, $seconds);
    $stmt->execute();

    $result = $stmt->get_result()->fetch_assoc();

    if ($result['total'] >= $limit) {

        http_response_code(429);

        die(json_encode([
            "success" => false,
            "message" => "Too many requests"
        ]));
    }

    $endpoint = $_SERVER['REQUEST_URI'];

    $stmt = $conn->prepare("
        INSERT INTO requests
        (ip, endpoint)
        VALUES (?, ?)
    ");

    $stmt->bind_param(
        "ss",
        $ip,
        $endpoint
    );

    $stmt->execute();
}
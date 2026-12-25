<?php

function detectOS($ua){

    if(stripos($ua,'Windows') !== false)
        return 'Windows';

    if(stripos($ua,'Android') !== false)
        return 'Android';

    if(stripos($ua,'iPhone') !== false)
        return 'iOS';

    if(stripos($ua,'Mac') !== false)
        return 'macOS';

    if(stripos($ua,'Linux') !== false)
        return 'Linux';

    return 'Unknown';
}

function detectBrowser($ua){

    if(stripos($ua,'Chrome') !== false)
        return 'Chrome';

    if(stripos($ua,'Firefox') !== false)
        return 'Firefox';

    if(stripos($ua,'Safari') !== false)
        return 'Safari';

    if(stripos($ua,'Edg') !== false)
        return 'Edge';

    return 'Unknown';
}

function detectDevice($ua){

    if(
        preg_match(
            '/mobile|android|iphone/i',
            $ua
        )
    ){
        return 'Mobile';
    }

    return 'Desktop';
}

function isBanned($conn)
{
    $ip = $_SERVER['REMOTE_ADDR'];

    $stmt = $conn->prepare("
        SELECT id
        FROM bans
        WHERE ip = ?
        AND banned_until > NOW()
    ");

    $stmt->bind_param(
        "s",
        $ip
    );

    $stmt->execute();

    return
    $stmt
    ->get_result()
    ->num_rows > 0;
}
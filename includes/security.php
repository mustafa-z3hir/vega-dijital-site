<?php

function isBlockedUserAgent()
{
    $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';

    $blocked = [
        'curl',
        'python',
        'wget',
        'scrapy',
        'sqlmap'
    ];

    foreach ($blocked as $item) {

        if (
            stripos($ua, $item)
            !== false
        ) {
            return true;
        }
    }

    return false;
}
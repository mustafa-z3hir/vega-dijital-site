<?php

// Load config from environment variables when available (recommended for
// production / hosting). Falls back to local defaults for quick XAMPP/local
// setup. Never commit real credentials to this file — use a .env loader or
// your host's environment variable settings instead.
function env_or(string $key, $default) {
    $val = getenv($key);
    return ($val !== false && $val !== '') ? $val : $default;
}

define('DB_HOST', env_or('DB_HOST', 'localhost'));
define('DB_NAME', env_or('DB_NAME', 'vega_site'));
define('DB_USER', env_or('DB_USER', 'root'));
define('DB_PASS', env_or('DB_PASS', ''));

define('SITE_NAME', env_or('SITE_NAME', 'Vega Dijital'));

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
date_default_timezone_set('Europe/Istanbul');

// SMTP / Mail settings (fill in for SMTP delivery)
define('SMTP_ENABLED', filter_var(env_or('SMTP_ENABLED', 'false'), FILTER_VALIDATE_BOOLEAN));
define('SMTP_HOST', env_or('SMTP_HOST', 'smtp.example.com'));
define('SMTP_PORT', (int) env_or('SMTP_PORT', 587));
define('SMTP_USER', env_or('SMTP_USER', 'user@example.com'));
define('SMTP_PASS', env_or('SMTP_PASS', ''));
define('SMTP_FROM', env_or('SMTP_FROM', 'info@vegadijital.com'));
define('SMTP_FROM_NAME', env_or('SMTP_FROM_NAME', 'Vega Dijital'));
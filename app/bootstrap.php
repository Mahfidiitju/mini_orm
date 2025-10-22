<?php
if (getenv('APP_DEBUG') === 'true' || getenv('APP_DEBUG') === '1') {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
}


if ($tz = getenv('PHP_TIMEZONE')) {
    date_default_timezone_set($tz);
}


// JSON response helper
function json_response($data, int $status = 200)
{
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

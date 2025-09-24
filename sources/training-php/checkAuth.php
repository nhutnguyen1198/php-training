<?php
require 'vendor/autoload.php';

function getToken()
{
    // Lấy từ cookie
    if (isset($_COOKIE['auth_token'])) {
        return $_COOKIE['auth_token'];
    }
    return null;
}

function checkAuth()
{
    $token = getToken();
    if (!$token) {
        return false;
    }

    try {
        $redis = new Predis\Client([
            'scheme' => 'tcp',
            'host'   => 'web-redis', // sửa nếu cần (ví dụ "web-redis" khi dùng docker)
            'port'   => 6379,
        ]);

        $session = $redis->get("session:$token");
        if ($session) {
            $data = json_decode($session, true);
            return $data['user_id'] ?? false;
        }
    } catch (Exception $e) {
        // optional: error_log($e->getMessage());
        return false;
    }

    return false;
}
?>
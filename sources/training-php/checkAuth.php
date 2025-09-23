<?php
require 'vendor/autoload.php';

function getToken() {
    // Ưu tiên lấy từ cookie
    if (isset($_COOKIE['auth_token'])) {
        return $_COOKIE['auth_token'];
    }
    // Nếu dùng header Authorization Bearer
    if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
        if (preg_match('/Bearer\s(\S+)/', $_SERVER['HTTP_AUTHORIZATION'], $matches)) {
            return $matches[1];
        }
    }
    return null;
}

function checkAuth() {
    $token = getToken();
    if (!$token) return false;
    $redis = new Predis\Client([
        "scheme" => "tcp",
        "host" => "web-redis",
        "port" => 6379,
    ]);
    $session = $redis->get("session:$token");
    if ($session) {
        $data = json_decode($session, true);
        return $data['user_id'];
    }
    return false;
}
?>

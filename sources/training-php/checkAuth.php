<?php
require 'vendor/autoload.php';

function getToken() {
    // Lấy từ cookie
    if (!empty($_COOKIE['auth_token'])) {
        return $_COOKIE['auth_token'];
    }
    // Lấy từ header Authorization (nếu dùng AJAX gửi Bearer token)
    $headers = [];
    if (function_exists('apache_request_headers')) {
        $headers = apache_request_headers();
    } elseif (isset($_SERVER['HTTP_AUTHORIZATION'])) {
        $headers['Authorization'] = $_SERVER['HTTP_AUTHORIZATION'];
    }
    if (isset($headers['Authorization'])) {
        if (preg_match('/Bearer\s(\S+)/', $headers['Authorization'], $matches)) {
            return $matches[1];
        }
    }
    return null;
}

function checkAuth() {
    $token = getToken();
    if (!$token) return false;
    try {
        $redis = new Predis\Client([
            "scheme" => "tcp",
            "host" => "127.0.0.1", // Sửa lại nếu không dùng Docker
            "port" => 6379,
        ]);
        $session = $redis->get("session:$token");
        if ($session) {
            $data = json_decode($session, true);
            return $data['user_id'] ?? false;
        }
    } catch (Exception $e) {
        // Có thể log lỗi kết nối Redis ở đây nếu cần
        return false;
    }
    return false;
}
?>

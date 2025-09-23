<?php
require 'vendor/autoload.php';

$token = $_COOKIE['auth_token'] ?? null;
if ($token) {
    $redis = new Predis\Client([
        "scheme" => "tcp",
        "host" => "web-redis",
        "port" => 6379,
    ]);
    $redis->del("session:$token");
    setcookie("auth_token", "", time() - 3600, "/");
}
?>
<script>
localStorage.removeItem('token');
window.location.href = 'login.php';
</script>

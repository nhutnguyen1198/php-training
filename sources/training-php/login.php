<?php
require_once 'models/UserModel.php';
require 'vendor/autoload.php';

$userModel = new UserModel();
$redis = new Predis\Client([
    "scheme" => "tcp",
    "host" => "web-redis", // hoặc tên service Docker
    "port" => 6379,
]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $user = $userModel->auth($username, $password);

    if ($user) {
        $token = bin2hex(random_bytes(32));
        $sessionData = [
            "user_id" => $user[0]['id'],
            "role" => $user[0]['type'] ?? "user"
        ];
        $redis->setex("session:$token", 3600, json_encode($sessionData));

        echo json_encode([
            "token" => $token,
            "message" => "Login successful"
        ]);
    } else {
        echo json_encode([
            "error" => "Login failed"
        ]);
    }
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>User form</title>
    <?php include 'views/meta.php' ?>
</head>

<body>
    <?php include 'views/header.php' ?>

    <div class="container">
        <div id="loginbox" style="margin-top:50px;" class="mainbox col-md-6 col-md-offset-3 col-sm-8 col-sm-offset-2">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <div class="panel-title">Login</div>
                    <div style="float:right; font-size: 80%; position: relative; top:-10px"><a href="#">Forgot
                            password?</a></div>
                </div>

                <div style="padding-top:30px" class="panel-body">
                    <form method="post" class="form-horizontal" role="form" id="loginForm">
                        <div class="margin-bottom-25 input-group">
                            <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                            <input id="login-username" type="text" class="form-control" name="username" value=""
                                placeholder="username or email">
                        </div>
                        <div class="margin-bottom-25 input-group">
                            <span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
                            <input id="login-password" type="password" class="form-control" name="password"
                                placeholder="password">
                        </div>
                        <div class="margin-bottom-25">
                            <input type="checkbox" tabindex="3" class="" name="remember" id="remember">
                            <label for="remember"> Remember Me</label>
                        </div>
                        <div class="margin-bottom-25 input-group">
                            <!-- Button -->
                            <div class="col-sm-12 controls">
                                <button type="submit" name="submit" value="submit"
                                    class="btn btn-primary">Submit</button>
                                <a id="btn-fblogin" href="#" class="btn btn-primary">Login with Facebook</a>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-md-12 control">
                                <div id="loginError" style="color:red"></div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('loginForm').addEventListener('submit', async function (e) {
            e.preventDefault();

            const form = e.target;
            const data = new FormData(form);
            const errorDiv = document.getElementById('loginError');

            errorDiv.textContent = ''; // reset lỗi

            try {
                const res = await fetch(form.action || window.location.pathname, {
                    method: 'POST',
                    body: data
                });

                if (!res.ok) throw new Error(`Server returned ${res.status}`);
                const result = await res.json();

                if (result.token) {
                    localStorage.setItem('token', result.token);
                    // Redirect ngay lập tức
                    window.location.href = 'list_users.php';
                } else {
                    errorDiv.textContent = result.error || 'Login failed';
                }
            } catch (err) {
                errorDiv.textContent = 'Network/server error, please try again.';
            }
        });
    </script>
</body>

</html>
<?php
session_start();
// 引用数据库连接文件
// 提示：此处引用数据库连接文件，完成数据库连接
//--------------在此补充缺失内容-------------
require "db_connection.php";


// 定义一个变量来存储错误信息
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $captcha = $_POST['captcha'];

    // 查询数据库，检查用户名和密码是否匹配
    if(isset($_SESSION['captcha']) && $captcha !== $_SESSION['captcha']) {
        //如果验证码不匹配，设置错误信息并停止后续操作
        $error = '验证码错误，请重试。';
    } else {
        // 提示：在这里编写SQL语句，使用预处理语句查询 `tb_user` 表中的用户名和密码是否匹配
        // 提示：使用 `:username` 和 `:password` 作为SQL语句中的占位符
//--------------在此补充缺失内容-------------
        $stmt = $conn->prepare("SELECT * FROM tb_user WHERE user_username = :username AND user_password = :password");
        // 提示：执行查询操作，绑定输入的用户名和密码
//--------------在此补充缺失内容-------------
        $stmt->execute(['username' => $username, 'password' => $password]);

        if ($stmt->rowCount() > 0) {
            // 如果用户名和密码匹配，登录成功
            // 可以跳转到主页或者其他页面
            header('Location: home.php');
            exit();
        } else {
            // 如果用户名或密码不匹配，设置错误信息
            $error = '用户名或密码错误，请重试。';
        }
    }
}

//生成验证码
$captcah_code = substr(md5(mt_rand()), 0, 5);
$_SESSION['captcha'] = $captcha_code;
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>用户登录</title>
    <link rel="stylesheet" href="../css/style1.css">
    <script>
        //点击刷新验证码
        function refreshCaptcha() {
            document.getElementById('captcha_img').src = 'generate_captcha.php' + Math.random();
        }
    </script>
</head>
<body>
    <div class="container">
        <h2>用户登录</h2>
        <?php if ($error): ?>
            <!-- 显示错误信息 -->
            <p style="color: red;"><?php echo $error; ?></p>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="用户名" required>
            <input type="password" name="password" placeholder="密码" required>

            <!--验证码显示和输入框-->
            <div>
                <label for="captcha">请输入验证码</label>
                <img id="captcha_img" src="generate_captcha.php" alt="验证码" style="vertical-align: middle" onclick="refreshCaptcha()">
                <input type="text" name="captcha" placeholder="验证码" required>
            </div>

            <button type="submit">登录</button>
        </form>
        <a href="register.php">没有账号？点击注册</a>
    </div>
</body>
</html>

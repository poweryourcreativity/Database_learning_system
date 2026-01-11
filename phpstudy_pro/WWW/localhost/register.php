<?php
require 'db_connection.php';  // 引用数据库连接文件

// 定义一个变量来存储错误信息
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // 查询数据库，检查用户名是否存在
    $stmt = $conn->prepare("SELECT * FROM tb_user WHERE user_username = :username");
    $stmt->execute(['username' => $username]);

    if ($stmt->rowCount() > 0) {
        // 如果用户名存在，设置错误信息
        $error = '用户名已存在，请选择其他用户名。';
    } else {
        // 用户名不存在，插入新用户
        $stmt = $conn->prepare("INSERT INTO tb_user (user_username, user_password) VALUES (:username, :password)");
        $stmt->execute(['username' => $username, 'password' => $password]);

        // 注册成功后可以跳转到登录页面
        header('Location: login.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>用户注册</title>
    <link rel="stylesheet" href="../css/style1.css">
</head>
<body>
    <div class="container">
        <h2>用户注册</h2>
        <?php if ($error): ?>
            <!-- 显示错误信息 -->
            <p style="color: red;"><?php echo $error; ?></p>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="用户名" required>
            <input type="password" name="password" placeholder="密码" required>
            <button type="submit">注册</button>
        </form>
        <a href="login.php">已有账号？点击登录</a>
    </div>
</body>
</html>

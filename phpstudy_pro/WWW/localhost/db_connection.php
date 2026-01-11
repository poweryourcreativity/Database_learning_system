<?php
$host = 'localhost';  
$db = 'db_study730';  
$user = 'root';  
$pass = '123456'; 
try {
    // 创建数据库连接对象，使用PDO（PHP Data Objects）
    $conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // 设置错误处理模式为异常
} catch (PDOException $e) {
    // 如果连接失败，输出错误信息
    die("数据库连接失败: " . $e->getMessage());
}
?>

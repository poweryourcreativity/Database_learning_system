<?php
// 提示：引用数据库连接文件，完成数据库连接
//--------------在此补充缺失内容-------------
require 'db_connection.php';


// 提示：编写查询语句，获取所有日志记录并按时间降序排序
//--------------在此补充缺失内容-------------
$stmt = $conn->prepare("SELECT * FROM tb_log ORDER BY log_date DESC");
$stmt->execute();
 // 提示：获取查询结果并存储为关联数组
//--------------在此补充缺失内容-------------
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>日志查询</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>

    <!-- 侧边栏保持不变 -->
    <div class="sidebar">
        <h3>导航</h3>
        <a href="./home.php"><i class="fa fa-home"></i> 用户管理</a>
        <a href="./grades.php"><i class="fa fa-users"></i> 成绩查询</a>
        <a href="./class_query.php"><i class="fa fa-cogs"></i> 班级查询</a>
        <a href="./log_query.php"><i class="fa fa-graduation-cap"></i> 日志查询</a>
        <a href="./sql_executor.php"><i class="fa fa-code"></i> SQL语句执行</a>
    </div>

    <div class="container">
        <h2>日志查询</h2>

        <!-- 日志表格 -->
        <h3>日志记录</h3>
        <table>
            <thead>
                <tr>
                    <th>日志ID</th>
                    <th>记录时间</th>
                    <th>日志信息</th>
                </tr>
            </thead>
            <tbody>
                <!-- 提示：在这里循环遍历日志记录，将日志信息显示到表格中 -->
                <?php foreach ($logs as $log): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($log['log_id']); ?></td>
                        <td><?php echo htmlspecialchars($log['log_date']); ?></td>
                        <td><?php echo htmlspecialchars($log['log_info']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

<?php
 // 提示：引用数据库连接文件，完成数据库连接
//--------------在此补充缺失内容-------------
require 'db_connection.php';

$classId = '';
$error_message = '';
$total_students = null;

// 处理表单提交
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $classId = $_POST['classId'];

    if (!empty($classId)) {
        try {
            // 提示：使用PDO调用存储函数来查询班级总人数
//--------------在此补充缺失内容-------------
            $stmt = $conn->prepare("SELECT GetClassTotalStudents(:classId) AS total_students");
            $stmt->bindParam(':classId', $classId, PDO::PARAM_STR);
            $stmt->execute();
            
            
            // 提示：从存储函数返回的结果中获取查询结果
//--------------在此补充缺失内容-------------
            $result = $stmt->fetch(PDO::FETCH_ASSOC);


            // 如果查询结果为空，设置错误消息
            if ($result) {
                $total_students = $result['total_students'];
            } else {
                $error_message = '查询失败，请检查班号。';
            }

        } catch (Exception $e) {
            $error_message = '查询失败，请检查输入信息或联系管理员。';
        }
    } else {
        $error_message = '请输入班号。';
    }
}
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>班级人数查询</title>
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
        <h2>班级人数查询</h2>

        <!-- 表单部分 -->
        <form method="POST" action="class_query.php">
            <label for="classId">请输入班号：</label>
            <input type="text" name="classId" id="classId" placeholder="班号" value="<?php echo htmlspecialchars($classId); ?>" required>
            <button type="submit">查询</button>
        </form>

        <!-- 显示错误消息 -->
        <?php if ($error_message): ?>
            <p style="color: red;"><?php echo $error_message; ?></p>
        <?php endif; ?>

        <!-- 班级总人数展示 -->
        <?php if ($total_students !== null): ?>
            <h3>班级人数详情</h3>
            <table>
                <thead>
                    <tr>
                        <th>班号</th>
                        <th>总人数</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?php echo htmlspecialchars($classId); ?></td>
                        <td><?php echo htmlspecialchars($total_students); ?></td>
                    </tr>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>

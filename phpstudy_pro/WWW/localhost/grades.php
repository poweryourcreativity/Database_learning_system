<?php
// 提示：引用数据库连接文件，完成数据库连接
//--------------在此补充缺失内容-------------
require 'db_connection.php';

$studentId = '';
$error_message = '';
$results = [];

// 处理表单提交
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = $_POST['studentId'];

    if (!empty($studentId)) {
        try {
            // 提示：使用PDO调用存储过程，完成成绩查询功能
//--------------在此补充缺失内容-------------
            $stmt = $conn->prepare("CALL GetStudentGrades(:studentId)");
            $stmt->bindParam(':studentId', $studentId, PDO::PARAM_INT);
            $stmt->execute();
            
            // 提示：从存储过程中获取查询结果
//--------------在此补充缺失内容-------------
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // 如果没有找到数据，设置错误消息
            if (empty($results)) {
                $error_message = '没有找到该学号对应的成绩。';
            }

        } catch (Exception $e) {
            $error_message = '查询失败，请检查输入信息或联系管理员。';
        }
    } else {
        $error_message = '请输入学号。';
    }
}
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>成绩查询</title>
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
        <h2>学生成绩查询</h2>

        <!-- 表单部分 -->
        <form method="POST" action="grades.php">
            <label for="studentId">请输入学号：</label>
            <input type="text" name="studentId" id="studentId" placeholder="学号" value="<?php echo htmlspecialchars($studentId); ?>" required>
            <button type="submit">查询</button>
        </form>

        <!-- 显示错误消息 -->
        <?php if ($error_message): ?>
            <p style="color: red;"><?php echo $error_message; ?></p>
        <?php endif; ?>

        <!-- 成绩结果展示 -->
        <?php if (!empty($results)): ?>
            <h3>成绩详情</h3>
            <table>
                <thead>
                    <tr>
                        <th>学生姓名</th>
                        <th>课程名称</th>
                        <th>成绩分数</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $row): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['学生姓名']); ?></td>
                            <td><?php echo htmlspecialchars($row['课程名称']); ?></td>
                            <td><?php echo htmlspecialchars($row['成绩分数']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>

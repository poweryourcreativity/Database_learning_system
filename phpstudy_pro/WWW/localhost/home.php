<?php
// 引用数据库连接文件

//--------------在此补充缺失内容-------------
require 'db_connection.php';

// 定义每页显示的用户数量
$users_per_page = 5;

// 计算总页数
// 提示：通过查询 `tb_user` 表的记录总数，并计算总页数

//--------------在此补充缺失内容-------------
$total_users = $conn->query('SELECT COUNT(*) FROM tb_user')->fetchColumn();
$total_pages = ceil($total_users / $users_per_page);

// 获取当前页码，默认是第一页
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $users_per_page;

// 查询当前页的用户
// 提示：编写SQL查询语句，使用 `LIMIT` 和 `OFFSET` 来实现分页查询

//--------------在此补充缺失内容-------------
$stmt = $conn->prepare('SELECT * FROM tb_user LIMIT :limit OFFSET :offset');
$stmt->bindValue(':limit', $users_per_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 错误信息初始化
$error_message = '';

// 处理删除用户
// 提示：使用SQL的 `DELETE` 语句，根据用户的 `user_id` 删除记录
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
//--------------在此补充缺失内容-------------
    $conn->exec("DELETE FROM tb_user WHERE user_id =$delete_id");
    header('Location: home.php?page=' . $current_page);
    exit();
}

// 处理添加用户
if (isset($_POST['add_user'])) {
    $new_username = $_POST['new_username'];
    $new_password = $_POST['new_password'];

    // 检查用户名是否已存在
    // 提示：查询数据库是否已存在该用户名
//--------------在此补充缺失内容-------------
    $check_user = $conn->prepare("SELECT * FROM tb_user WHERE user_username = :username");
    $check_user->execute(['username' => $new_username]);

    if ($check_user->rowCount() > 0) {
        // 如果用户名已存在，设置错误信息
        $error_message = '用户名已存在，请选择其他用户名。';
    } else {
        // 提示：使用SQL `INSERT` 语句将新用户插入到数据库
//--------------在此补充缺失内容-------------
        $conn->exec("INSERT INTO tb_user (user_username,user_password) VALUES ('$new_username','$new_password')");
        header('Location: home.php?page=' . $current_page);
        exit();
    }
}

// 处理更新用户
if (isset($_POST['edit_user'])) {
    $edit_id = $_POST['edit_id'];
    $edit_username = $_POST['edit_username'];
    $edit_password = $_POST['edit_password'];

    // 检查修改后的用户名是否已存在（排除自身）
    // 提示：查询数据库，排除当前修改的用户ID，检查修改后的用户名是否已存在
//--------------在此补充缺失内容-------------
    $check_user =$conn->prepare("SELECT * FROM tb_user WHERE user_username = :username AND user_id != :id");
    $check_user->execute(['username' => $edit_username, 'id' => $edit_id]);

    if ($check_user->rowCount() > 0) {
        // 如果用户名已存在，设置错误信息
        $error_message = '修改的用户名已存在，请选择其他用户名。';
    } else {
        // 提示：使用SQL `UPDATE` 语句更新用户信息
//--------------在此补充缺失内容-------------
        $conn->exec("UPDATE tb_user SET user_username = '$edit_username',user_password = '$edit_password' WHERE user_id= $edit_id");
        header('Location: home.php?page=' . $current_page);
        exit();
    }
}

// 处理登出请求
if (isset($_GET['logout'])) {
    // 处理用户登出逻辑，例如销毁会话
    session_start();
    session_destroy();
    header('Location: login.php');  // 登出后跳转到登录页面
    exit();
}
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>主页</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>

    <!-- 侧边栏 -->
    <div class="sidebar">

        <h3>导航</h3>
        <a href="./home.php"><i class="fa fa-home"></i> 用户管理</a>
        <a href="./grades.php"><i class="fa fa-users"></i> 成绩查询</a>
        <a href="./class_query.php"><i class="fa fa-cogs"></i> 班级查询</a>
        <a href="./log_query.php"><i class="fa fa-graduation-cap"></i> 日志查询</a>
        <a href="./sql_executor.php"><i class="fa fa-code"></i> SQL语句执行</a>

    </div>

    <div class="container">
        
        <h2>用户管理系统</h2>

        <!-- 显示错误信息 -->
        <?php if ($error_message): ?>
            <p style="color: red; font-size: 18px;"><?php echo $error_message; ?></p>
        <?php endif; ?>

        <!-- 添加用户按钮位于表格上方 -->
        <button onclick="document.getElementById('addDialog').showModal()">添加用户</button>

        <!-- 用户列表表格 -->
        <h3>用户列表</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>用户名</th>
                <th>操作</th>
            </tr>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?php echo $user['user_id']; ?></td>
                <td><?php echo $user['user_username']; ?></td>
                <td>
                    <!-- 删除按钮 -->
                    <button onclick="openDeleteDialog(<?php echo $user['user_id']; ?>)">删除</button>
                    <!-- 修改按钮 -->
                    <button onclick="openEditDialog(<?php echo $user['user_id']; ?>, '<?php echo $user['user_username']; ?>')">修改</button>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>

        <!-- 分页功能 -->
        <div class="pagination">
            <?php for ($page = 1; $page <= $total_pages; $page++): ?>
                <a href="home.php?page=<?php echo $page; ?>" class="<?php if ($page == $current_page) echo 'current'; ?>">
                    <?php echo $page; ?>
                </a>
            <?php endfor; ?>
        </div>
        <button class="logout-button" onclick="window.location.href='home.php?logout=true'">登出</button>
    </div>

    <!-- 添加用户弹出框 -->
    <dialog id="addDialog">
        <form method="POST">
            <h3>添加用户</h3>
            <input type="text" name="new_username" placeholder="用户名" required>
            <input type="text" name="new_password" placeholder="密码" required>
            <div class="dialog-buttons">
                <button type="submit" name="add_user">添加</button>
                <button type="button" onclick="document.getElementById('addDialog').close()">取消</button>
            </div>
        </form>
    </dialog>

    <!-- 修改用户弹出框 -->
    <dialog id="editDialog">
        <form method="POST">
            <h3>修改用户</h3>
            <input type="hidden" name="edit_id" id="edit_id">
            <input type="text" name="edit_username" id="edit_username" required>
            <input type="text" name="edit_password" placeholder="新密码" required>
            <div class="dialog-buttons">
                <button type="submit" name="edit_user">修改</button>
                <button type="button" onclick="document.getElementById('editDialog').close()">取消</button>
            </div>
        </form>
    </dialog>

    <!-- 删除确认弹出框 -->
    <dialog id="deleteDialog">
        <h3>确认删除</h3>
        <p>你确定要删除该用户吗？</p>
        <form method="GET">
            <input type="hidden" name="delete_id" id="delete_id">
            <div class="dialog-buttons">
                <button type="submit">确认</button>
                <button type="button" onclick="document.getElementById('deleteDialog').close()">取消</button>
            </div>
        </form>
    </dialog>

    <script>
        // 打开删除对话框
        function openDeleteDialog(id) {
            document.getElementById('delete_id').value = id;
            document.getElementById('deleteDialog').showModal();
        }

        // 打开修改对话框并填充数据
        function openEditDialog(id, username) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_username').value = username;
            document.getElementById('editDialog').showModal();
        }
    </script>
</body>
</html>

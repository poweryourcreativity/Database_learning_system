<?php
require 'db_connection.php';  // 引用数据库连接文件

$query = '';
$results = [];
$error_message = '';
$success_message = '';

// 处理表单提交
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $query = trim($_POST['query']);

    if (!empty($query)) {
        try {
            // 使用PDO执行SQL查询
            $stmt = $conn->prepare($query);
            $stmt->execute();

            // 如果SQL语句是SELECT类型，获取查询结果
            if (preg_match('/^SELECT/i', $query)) {
                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (empty($results)) {
                    $success_message = '查询成功，但没有返回任何结果。';
                }
            } else {
                // 如果不是SELECT语句，执行成功后显示成功信息
                $success_message = 'SQL语句执行成功！';
            }
        } catch (PDOException $e) {
            // 捕获SQL执行错误
            $error_message = 'SQL执行错误：' . $e->getMessage();
        }
    } else {
        $error_message = '请输入有效的SQL语句。';
    }
}
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SQL 执行页面</title>
<link rel="stylesheet" href="./css/style2.css">

</head>
<body>

<style>





    </style>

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
        <h2>SQL 语句执行器</h2>

        <!-- SQL 输入框和提交按钮 -->
        <form method="POST" action="sql_executor.php">
            <label for="query">请输入SQL语句：</label>
            <textarea name="query" id="query" rows="5" cols="80" placeholder="输入您的SQL语句" required><?php echo htmlspecialchars($query); ?></textarea>
            <br>
            <button type="submit" style="
    background: linear-gradient(to right, #3498db, #2980b9);
    color: white;
    border: none;
    padding: 12px 25px;
    font-size: 14px;
    cursor: pointer;
    border-radius: 5px;
    margin: 10px 5px;
    transition: background 0.3s ease-in-out, transform 0.2s;
" onmouseover="this.style.background='#2980b9'; this.style.transform='translateY(-2px)';" onmouseout="this.style.background='linear-gradient(to right, #3498db, #2980b9)'; this.style.transform='translateY(0)';">执行SQL语句</button>
        </form>

        <!-- 显示错误消息 -->
        <?php if ($error_message): ?>
            <p style="color: red;"><?php echo $error_message; ?></p>
        <?php endif; ?>

        <!-- 显示成功消息 -->
        <?php if ($success_message): ?>
            <p style="color: green;"><?php echo $success_message; ?></p>
        <?php endif; ?>

        <!-- 查询结果展示 -->
        <?php if (!empty($results)): ?>
            <h3>查询结果</h3>
            <table>
                <thead>
                    <tr>
                        <?php foreach (array_keys($results[0]) as $column): ?>
                            <th><?php echo htmlspecialchars($column); ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $row): ?>
                        <tr>
                            <?php foreach ($row as $value): ?>
                                <td><?php echo htmlspecialchars($value); ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>



</body>

<div id="ai-assistant-container">
    <script src="assets/demo_layout.js"></script>

<link rel="stylesheet" crossorigin href="https://g.alicdn.com/aliyun-documentation/web-chatbot-ui/0.0.24/index.css" />
<script type="module" crossorigin src="https://g.alicdn.com/aliyun-documentation/web-chatbot-ui/0.0.24/index.js"></script>
<script>
  window.CHATBOT_CONFIG = {
    endpoint: "https://webchat-bot-uho-wpyodqrybb.cn-hangzhou.fcapp.run/chat", // 可以替换为 https://{your-fc-http-trigger-domain}/chat
    displayByDefault: false, // 默认不显示 AI 助手对话框
    title: 'AI 助手', // 自定义 AI 助手标题
    draggable: true, // 是否开启拖拽
    aiChatOptions: { // 自定义取值参考：https://docs.nlkit.com/nlux/reference/ui/ai-chat#conversation-options
      conversationOptions: { // 自定义取值参考：https://docs.nlkit.com/nlux/reference/ui/ai-chat#conversation-options
        conversationStarters: [
          {prompt: '介绍MySQL数据库'},
          {prompt: 'MySQL常用函数'},
          {prompt: 'MySQL常见命令'},
        ]
      },
      displayOptions: { // 自定义取值参考：https://docs.nlkit.com/nlux/reference/ui/ai-chat#display-options
        height: 600,
        // width: 400,
      },
      personaOptions: { // 自定义取值参考：https://docs.nlkit.com/nlux/reference/ui/ai-chat#chat-personas
        assistant: {
          name: '你好，我是你的 AI 助手',
          // AI 助手的图标
          avatar: 'https://img.alicdn.com/imgextra/i2/O1CN01Pda9nq1YDV0mnZ31H_!!6000000003025-54-tps-120-120.apng',
          tagline: '您可以尝试点击下方的快捷入口开启体验！',
        }
      },
      messageOptions: { // 自定义取值参考：https://docs.nlkit.com/nlux/reference/ui/ai-chat#message-options
        waitTimeBeforeStreamCompletion: 'never'
      }
    },
    dataProcessor: {
      /**
      * 在向后端大模型应用发起请求前改写 Prompt。
      * 比如可以用于总结网页场景，在发送前将网页内容包含在内，同时避免在前端显示这些内容。
      * @param {string} prompt - 用户输入的 Prompt
      * @param {string}  - 改写后的 Prompt
      */
      rewritePrompt(prompt) {
        return prompt;
      }
    }
  };
</script>

</div>
</html>

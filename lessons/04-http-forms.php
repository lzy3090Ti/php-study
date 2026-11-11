<?php

declare(strict_types=1);

/*
 * 第4课：HTTP、表单、会话、输出转义
 * 运行方式：
 * php -S 127.0.0.1:8001 -t .
 * 浏览器打开：http://127.0.0.1:8001/lessons/04-http-forms.php
 */

session_start();

//输出到HTML的内容必须统一转义，否则用户输入里的标签会被浏览器执行
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

$errors = [];
$oldTitle = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $oldTitle = trim((string) ($_POST["title"] ?? ""));
    $minutesText = trim((string) ($_POST["minutes"] ?? ""));

    if (mb_strlen($oldTitle) < 2) {
        $errors[] = "任务标题至少需要2个字符";
    }

    //filter_var比直接(int)更明确，也能拒绝不合法的整数文本
    $minutes = filter_var($minutesText, FILTER_VALIDATE_INT, [
        "options" => ["min_range" => 1, "max_range" => 600],
    ]);
    if ($minutes === false) {
        $errors[] = "学习时长必须是1到600之间的整数";
    }

    if ($errors === []) {
        //Session适合保存短暂的跨请求数据，不适合保存大量业务数据
        $_SESSION["last_task"] = [
            "title" => $oldTitle,
            "minutes" => $minutes,
        ];
        $_SESSION["flash"] = "任务已经暂时保存到Session";

        //POST成功后重定向，避免用户刷新时重复提交，这叫PRG模式
        header("Location: " . $_SERVER["PHP_SELF"], true, 303);
        exit;
    }
}

$flash = $_SESSION["flash"] ?? null;
$lastTask = $_SESSION["last_task"] ?? null;
unset($_SESSION["flash"]);

?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP表单与Session</title>
    <style>
        body {
            max-width: 680px;
            margin: 40px auto;
            padding: 0 20px;
            color: #1f272b;
            font-family: "Avenir Next", Arial, sans-serif;
            line-height: 1.6;
        }
        form {
            border: 1px solid #d4d7d5;
            border-radius: 8px;
            padding: 20px;
        }
        label {
            display: block;
            margin: 12px 0 6px;
            font-weight: 700;
        }
        input {
            width: 100%;
            box-sizing: border-box;
            border: 1px solid #aeb5b2;
            border-radius: 5px;
            padding: 10px;
            font: inherit;
        }
        button {
            margin-top: 16px;
            border: 0;
            border-radius: 5px;
            background: #176d65;
            padding: 10px 16px;
            color: #fff;
            font: inherit;
            font-weight: 700;
        }
        .error {
            color: #9c2f20;
        }
        .flash {
            border-left: 3px solid #176d65;
            background: #edf6f4;
            padding: 10px 14px;
        }
    </style>
</head>
<body>
    <h1>PHP表单与Session</h1>

    <?php if ($flash !== null): ?>
        <p class="flash"><?= e((string) $flash) ?></p>
    <?php endif; ?>

    <?php foreach ($errors as $error): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endforeach; ?>

    <form method="post">
        <label for="title">任务标题</label>
        <input id="title" name="title" value="<?= e($oldTitle) ?>" required>

        <label for="minutes">预计分钟数</label>
        <input id="minutes" name="minutes" type="number" min="1" max="600" required>

        <button type="submit">保存到Session</button>
    </form>

    <?php if ($lastTask !== null): ?>
        <h2>最近保存</h2>
        <p>
            <?= e((string) $lastTask["title"]) ?>，
            <?= e((string) $lastTask["minutes"]) ?> 分钟
        </p>
    <?php endif; ?>
</body>
</html>

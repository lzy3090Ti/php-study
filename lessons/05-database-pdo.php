<?php

declare(strict_types=1);

/*
 * 第5课：PDO、预处理语句、事务、异常
 * 运行命令示例：
 * DB_DSN='mysql:host=127.0.0.1;dbname=study;charset=utf8mb4' \
 * DB_USER='root' DB_PASSWORD='password' php lessons/05-database-pdo.php
 *
 * 如果没有配置数据库，本文件只打印学习说明，不会假装连接成功。
 */

echo "========== PDO数据库访问 ==========\n";

if (!extension_loaded("pdo")) {
    echo "当前PHP没有PDO扩展，请先安装并启用PDO。" . PHP_EOL;
    exit;
}

$dsn = getenv("DB_DSN");
$user = getenv("DB_USER") ?: "";
$password = getenv("DB_PASSWORD") ?: "";

if ($dsn === false || $dsn === "") {
    echo "没有设置DB_DSN，下面展示的是课程代码模板。" . PHP_EOL;
    echo "建表SQL：" . PHP_EOL;
    echo <<<'SQL'
CREATE TABLE courses (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(120) NOT NULL,
    minutes INT UNSIGNED NOT NULL,
    completed TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL;
    echo PHP_EOL . PHP_EOL;
    echo "设置环境变量后，本文件会创建表、插入数据、查询并演示事务。" . PHP_EOL;
    exit;
}

try {
    $pdo = new PDO($dsn, $user, $password, [
        //异常模式能让SQL错误直接抛出，而不是悄悄返回false
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        //关闭模拟预处理，让数据库真正执行预处理
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS courses (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(120) NOT NULL,
    minutes INT UNSIGNED NOT NULL,
    completed TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL);

    //预处理语句把SQL结构和用户数据分开，防止SQL注入
    $insert = $pdo->prepare(
        "INSERT INTO courses (title, minutes, completed) VALUES (:title, :minutes, :completed)",
    );
    $insert->execute([
        ":title" => "学习PDO预处理",
        ":minutes" => 90,
        ":completed" => 0,
    ]);

    $statement = $pdo->prepare(
        "SELECT id, title, minutes, completed FROM courses WHERE completed = :completed ORDER BY id DESC",
    );
    $statement->execute([":completed" => 0]);
    $courses = $statement->fetchAll();

    echo "未完成任务：" . count($courses) . PHP_EOL;
    foreach ($courses as $course) {
        echo "{$course['title']}，{$course['minutes']}分钟" . PHP_EOL;
    }

    //事务保证多个写操作要么全部成功，要么全部回滚
    $pdo->beginTransaction();
    try {
        $update = $pdo->prepare("UPDATE courses SET completed = 1 WHERE id = :id");
        $update->execute([":id" => $courses[0]["id"] ?? 0]);
        $pdo->commit();
    } catch (Throwable $error) {
        $pdo->rollBack();
        throw $error;
    }
} catch (PDOException $error) {
    //生产环境不要把数据库账号、完整SQL和堆栈直接显示给用户
    error_log($error->getMessage());
    echo "数据库操作失败，请检查日志。" . PHP_EOL;
    exit(1);
}

//小练习：
//1. 增加删除和修改任务的方法。
//2. 给title增加UNIQUE索引，并处理重复标题。
//3. 解释为什么不能把用户输入直接拼进SQL字符串。

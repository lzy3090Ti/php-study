<?php

declare(strict_types=1);

/*
 * 第6课：密码、CSRF、XSS、文件上传
 * 运行命令：php lessons/06-security.php
 */

echo "========== 密码哈希 ==========\n";

$password = "StudentPassword123!";
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "数据库只保存哈希：" . $hash . PHP_EOL;
var_dump(password_verify($password, $hash));
var_dump(password_verify("wrong-password", $hash));

//密码哈希每次都会带随机盐，所以同一密码生成的哈希通常不同
//不要使用md5、sha1保存密码，它们速度太快，不适合抵抗暴力破解


echo "\n========== XSS输出转义 ==========\n";

function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

$userComment = '<script>alert("xss")</script>';
echo "危险原样输出：" . $userComment . PHP_EOL;
echo "安全转义输出：" . escapeHtml($userComment) . PHP_EOL;


echo "\n========== CSRF令牌 ==========\n";

//实际项目要把令牌存入Session，并在POST请求提交时比较
$sessionToken = bin2hex(random_bytes(32));
$formToken = $sessionToken;

//hash_equals用于比较安全令牌，减少基于时间差的推测风险
var_dump(hash_equals($sessionToken, $formToken));
var_dump(hash_equals($sessionToken, "forged-token"));


echo "\n========== 输入验证 ==========\n";

function validateCourseInput(array $input): array
{
    $errors = [];
    $title = trim((string) ($input["title"] ?? ""));
    $minutes = filter_var($input["minutes"] ?? null, FILTER_VALIDATE_INT, [
        "options" => ["min_range" => 1, "max_range" => 600],
    ]);
    $category = (string) ($input["category"] ?? "other");

    if (mb_strlen($title) < 2 || mb_strlen($title) > 120) {
        $errors["title"] = "标题长度必须在2到120个字符之间";
    }
    if ($minutes === false) {
        $errors["minutes"] = "时长必须是1到600之间的整数";
    }
    if (!in_array($category, ["language", "web", "database", "other"], true)) {
        $errors["category"] = "分类不合法";
    }

    return [
        "valid" => $errors === [],
        "data" => [
            "title" => $title,
            "minutes" => $minutes,
            "category" => $category,
        ],
        "errors" => $errors,
    ];
}

var_export(validateCourseInput([
    "title" => "学习SQL注入防护",
    "minutes" => "120",
    "category" => "database",
]));
echo PHP_EOL;

//文件上传安全要点：
//1. 限制大小、数量和允许的MIME类型。
//2. 不信任客户端文件名，服务端重新生成随机文件名。
//3. 上传目录不能放在可执行PHP脚本的位置。
//4. 图片文件还要检查真实内容和尺寸。
//5. 不要把用户上传文件直接用于include、require或命令行参数。

//小练习：
//1. 为什么password_hash比md5更适合保存密码？
//2. 为什么只在前端验证表单还不够？
//3. 写出一次登录表单和一次POST请求的CSRF保护流程。

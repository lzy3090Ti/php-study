<?php

declare(strict_types=1);

/*
 * 第7课：JSON API
 * 启动服务：
 * php -S 127.0.0.1:8002 -t .
 * GET测试：
 * curl http://127.0.0.1:8002/lessons/07-json-api.php
 * POST测试：
 * curl -X POST http://127.0.0.1:8002/lessons/07-json-api.php \
 *   -H 'Content-Type: application/json' \
 *   -d '{"title":"学习REST API","minutes":60}'
 */

//响应头必须在输出任何正文之前设置
header("Content-Type: application/json; charset=utf-8");
header("X-Content-Type-Options: nosniff");

function respond(array $payload, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

$method = $_SERVER["REQUEST_METHOD"] ?? "GET";

if ($method === "GET") {
    respond([
        "ok" => true,
        "message" => "JSON API正在运行",
        "requestId" => bin2hex(random_bytes(6)),
    ]);
}

if ($method !== "POST") {
    respond([
        "ok" => false,
        "error" => "只支持GET和POST",
    ], 405);
}

$rawBody = file_get_contents("php://input");

try {
    $body = json_decode($rawBody ?: "", true, 512, JSON_THROW_ON_ERROR);
} catch (JsonException $error) {
    respond([
        "ok" => false,
        "error" => "请求体不是合法JSON",
    ], 400);
}

$title = trim((string) ($body["title"] ?? ""));
$minutes = filter_var($body["minutes"] ?? null, FILTER_VALIDATE_INT, [
    "options" => ["min_range" => 1, "max_range" => 600],
]);

if (mb_strlen($title) < 2 || $minutes === false) {
    respond([
        "ok" => false,
        "error" => "标题至少2个字符，分钟数必须是1到600的整数",
    ], 422);
}

//真实项目会在这里调用Repository并写入数据库
respond([
    "ok" => true,
    "data" => [
        "id" => bin2hex(random_bytes(8)),
        "title" => $title,
        "minutes" => $minutes,
    ],
], 201);

//常用状态码：
//200成功，201创建成功，400请求格式错误，401未登录
//403已登录但无权限，404资源不存在，405方法不允许
//409状态冲突，422字段校验失败，500服务器内部错误

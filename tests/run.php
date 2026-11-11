<?php

declare(strict_types=1);

namespace Study\Tests;

use InvalidArgumentException;
use RuntimeException;
use Study\CourseRepository;
use Study\JsonStore;

require_once dirname(__DIR__) . "/src/JsonStore.php";
require_once dirname(__DIR__) . "/src/CourseRepository.php";

$passed = 0;
$failed = 0;

function assertSame(mixed $expected, mixed $actual, string $message): void
{
    global $passed, $failed;

    if ($expected === $actual) {
        $passed++;
        echo "[通过] {$message}" . PHP_EOL;
        return;
    }

    $failed++;
    echo "[失败] {$message}" . PHP_EOL;
    echo "预期：" . var_export($expected, true) . PHP_EOL;
    echo "实际：" . var_export($actual, true) . PHP_EOL;
}

function assertThrows(callable $callback, string $message): void
{
    global $passed, $failed;

    try {
        $callback();
    } catch (InvalidArgumentException) {
        $passed++;
        echo "[通过] {$message}" . PHP_EOL;
        return;
    }

    $failed++;
    echo "[失败] {$message}" . PHP_EOL;
}

$testFile = sys_get_temp_dir() . "/php-study-test-" . bin2hex(random_bytes(6)) . ".json";
$store = new JsonStore($testFile);
$repository = new CourseRepository($store);

try {
    assertSame([], $repository->all(), "初始数据为空");

    $task = $repository->add("学习PHP测试", 60, "language");
    assertSame("学习PHP测试", $task["title"], "新增任务保留标题");
    assertSame(1, count($repository->all()), "新增任务写入存储");

    $repository->toggle((string) $task["id"]);
    $updated = $repository->all()[0];
    assertSame(true, $updated["completed"], "切换任务完成状态");

    $stats = $repository->statistics();
    assertSame(1, $stats["completed"], "统计已完成数量");
    assertSame(60, $stats["minutes"], "统计预计分钟");

    assertThrows(
        static fn () => $repository->add("A", 60, "language"),
        "拒绝过短标题",
    );
    assertThrows(
        static fn () => $repository->delete("missing-id"),
        "拒绝删除不存在的任务",
    );

    $repository->delete((string) $task["id"]);
    assertSame([], $repository->all(), "删除任务后存储为空");
} catch (RuntimeException $error) {
    $failed++;
    echo "[失败] 测试运行时错误：" . $error->getMessage() . PHP_EOL;
} finally {
    if (is_file($testFile)) {
        unlink($testFile);
    }
}

echo PHP_EOL . "通过：{$passed}，失败：{$failed}" . PHP_EOL;
exit($failed === 0 ? 0 : 1);

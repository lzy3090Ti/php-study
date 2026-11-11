<?php

declare(strict_types=1);

namespace Study;

use InvalidArgumentException;

//Repository负责业务规则和数据访问边界，页面只负责接收请求和渲染
//以后把JSON替换成MySQL时，页面和测试不需要大面积重写
final class CourseRepository
{
    public function __construct(private readonly JsonStore $store)
    {
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function all(): array
    {
        return $this->store->read();
    }

    /**
     * @return array<string, mixed>
     */
    public function add(string $title, int $minutes, string $category = "other"): array
    {
        $title = trim($title);
        if (mb_strlen($title) < 2 || mb_strlen($title) > 120) {
            throw new InvalidArgumentException("任务标题长度必须在2到120个字符之间");
        }
        if ($minutes < 1 || $minutes > 600) {
            throw new InvalidArgumentException("学习时长必须在1到600分钟之间");
        }
        if (!in_array($category, ["language", "web", "database", "other"], true)) {
            throw new InvalidArgumentException("任务分类不合法");
        }

        $tasks = $this->store->read();
        $newTask = [
            "id" => bin2hex(random_bytes(8)),
            "title" => $title,
            "minutes" => $minutes,
            "category" => $category,
            "completed" => false,
            "createdAt" => (new \DateTimeImmutable())->format(DATE_ATOM),
        ];

        array_unshift($tasks, $newTask);
        $this->store->write($tasks);
        return $newTask;
    }

    public function toggle(string $id): void
    {
        $tasks = $this->store->read();
        $found = false;

        foreach ($tasks as &$task) {
            if (($task["id"] ?? null) === $id) {
                $task["completed"] = !(bool) ($task["completed"] ?? false);
                $found = true;
                break;
            }
        }
        unset($task);

        if (!$found) {
            throw new InvalidArgumentException("任务不存在");
        }

        $this->store->write($tasks);
    }

    public function delete(string $id): void
    {
        $tasks = $this->store->read();
        $remaining = array_values(array_filter(
            $tasks,
            static fn (array $task): bool => ($task["id"] ?? null) !== $id,
        ));

        if (count($remaining) === count($tasks)) {
            throw new InvalidArgumentException("任务不存在");
        }

        $this->store->write($remaining);
    }

    /**
     * @return array{total:int, active:int, completed:int, minutes:int}
     */
    public function statistics(): array
    {
        $tasks = $this->store->read();
        $completed = count(array_filter(
            $tasks,
            static fn (array $task): bool => (bool) ($task["completed"] ?? false),
        ));

        return [
            "total" => count($tasks),
            "active" => count($tasks) - $completed,
            "completed" => $completed,
            "minutes" => array_sum(array_map(
                static fn (array $task): int => (int) ($task["minutes"] ?? 0),
                $tasks,
            )),
        ];
    }
}

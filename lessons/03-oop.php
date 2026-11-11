<?php

declare(strict_types=1);

/*
 * 第3课：类、接口、继承、枚举
 * 运行命令：php lessons/03-oop.php
 */

namespace Study\Lesson;

//枚举适合表示有限状态，避免到处写没有约束的字符串
enum TaskStatus: string
{
    case Pending = "pending";
    case Completed = "completed";

    public function label(): string
    {
        return match ($this) {
            self::Pending => "待完成",
            self::Completed => "已完成",
        };
    }
}

//接口只规定能力，不关心内部怎么实现
interface Reportable
{
    public function summary(): string;
}

abstract class Task implements Reportable
{
    //构造函数参数提升可以同时声明属性并赋值
    public function __construct(
        protected string $title,
        private int $minutes,
        protected TaskStatus $status = TaskStatus::Pending,
    ) {
        if ($title === "" || $minutes <= 0) {
            throw new \InvalidArgumentException("任务标题和时长必须有效");
        }
    }

    public function title(): string
    {
        return $this->title;
    }

    public function minutes(): int
    {
        return $this->minutes;
    }

    public function status(): TaskStatus
    {
        return $this->status;
    }

    public function complete(): static
    {
        $this->status = TaskStatus::Completed;
        return $this;
    }

    public function summary(): string
    {
        return "[{$this->status->label()}] {$this->title}，预计{$this->minutes}分钟";
    }

    abstract public function kind(): string;
}

class StudyTask extends Task
{
    public function kind(): string
    {
        return "学习任务";
    }
}

class ProjectTask extends Task
{
    public function __construct(
        string $title,
        int $minutes,
        private string $repository,
    ) {
        parent::__construct($title, $minutes);
    }

    public function kind(): string
    {
        return "项目任务：" . $this->repository;
    }
}

$tasks = [
    new StudyTask("复习面向对象", 60),
    (new ProjectTask("完成课程记录系统", 240, "php-study"))->complete(),
];

foreach ($tasks as $task) {
    echo $task->kind() . PHP_EOL;
    echo $task->summary() . PHP_EOL;
}

//依赖注入：对象需要的数据由外部传入，方便替换和测试
final class TaskCounter
{
    /**
     * @param Task[] $tasks
     */
    public function countCompleted(array $tasks): int
    {
        return count(array_filter(
            $tasks,
            static fn (Task $task): bool => $task->status() === TaskStatus::Completed,
        ));
    }
}

$counter = new TaskCounter();
echo "已完成任务：" . $counter->countCompleted($tasks) . PHP_EOL;

//小练习：
//1. 增加ExamTask并保存考试日期。
//2. 给Task增加修改预计时长的方法，并防止传入负数。
//3. 解释接口、抽象类、普通类分别在什么场景使用。

<?php

declare(strict_types=1);

/*
 * 第2课：函数、作用域、闭包、数组
 * 运行命令：php lessons/02-functions-arrays.php
 */

echo "========== 函数 ==========\n";

//参数和返回值都写类型，函数边界会更清楚
function average(array $scores): float
{
    if ($scores === []) {
        throw new InvalidArgumentException("成绩数组不能为空");
    }

    return array_sum($scores) / count($scores);
}

echo average([80, 90, 100]) . PHP_EOL;

//默认参数要放在必填参数后面
function createWelcome(string $name, string $course = "PHP"): string
{
    return "欢迎{$name}学习{$course}";
}

echo createWelcome("zack") . PHP_EOL;

//可变参数会收集成数组
function sum(int ...$numbers): int
{
    return array_sum($numbers);
}

echo sum(1, 2, 3, 4, 5) . PHP_EOL;

//箭头函数适合短表达式，匿名函数适合多行逻辑
$double = fn (int $number): int => $number * 2;
echo $double(8) . PHP_EOL;

$prefix = "早上好";
$greet = function (string $name) use ($prefix): string {
    return "{$prefix}，{$name}";
};
echo $greet("小周") . PHP_EOL;

//闭包默认按值捕获外部变量；需要修改外部变量时使用引用
$count = 0;
$increase = function () use (&$count): int {
    return ++$count;
};

$increase();
$increase();
echo "闭包计数：" . $count . PHP_EOL;


echo "\n========== 数组 ==========\n";

$students = [
    ["name" => "小林", "score" => 86, "tags" => ["java", "sql"]],
    ["name" => "小周", "score" => 58, "tags" => ["html", "css"]],
    ["name" => "小陈", "score" => 94, "tags" => ["php", "mysql"]],
    ["name" => "小吴", "score" => 72, "tags" => ["php", "redis"]],
];

$names = array_map(
    static fn (array $student): string => $student["name"],
    $students,
);
echo implode("、", $names) . PHP_EOL;

$passed = array_filter(
    $students,
    static fn (array $student): bool => $student["score"] >= 60,
);
echo "及格人数：" . count($passed) . PHP_EOL;

$totalScore = array_reduce(
    $students,
    static fn (int $total, array $student): int => $total + $student["score"],
    0,
);
echo "总分：" . $totalScore . PHP_EOL;

//usort直接修改原数组，所以先复制一份
$ranking = $students;
usort(
    $ranking,
    static fn (array $left, array $right): int => $right["score"] <=> $left["score"],
);

foreach ($ranking as $index => $student) {
    echo ($index + 1) . ". {$student['name']}：{$student['score']}" . PHP_EOL;
}

//array_column适合把二维数组中的某一列提取出来
$scores = array_column($students, "score");
echo "最高分：" . max($scores) . PHP_EOL;

//数组解构可以直接取得列表元素
[$first, $second] = $students;
echo $first["name"] . " " . $second["name"] . PHP_EOL;

//展开运算符可以合并列表
$moreLanguages = ["Go", "Rust"];
$languages = ["PHP", "JavaScript", ...$moreLanguages];
echo implode(", ", $languages) . PHP_EOL;

//关联数组适合按名称取值，isset用于判断键是否存在
$course = [
    "title" => "PHP程序设计",
    "hours" => 48,
];
echo $course["title"] ?? "未知课程";
echo PHP_EOL;

//小练习：
//1. 根据tags统计每门技术出现次数。
//2. 写一个分页函数，接收数组、页码和每页数量。
//3. 用array_map和array_filter找出所有及格学生的姓名。

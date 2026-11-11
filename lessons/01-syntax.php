<?php

declare(strict_types=1);

/*
 * 第1课：变量、类型、运算符、条件、循环
 * 运行命令：php lessons/01-syntax.php
 *
 * 学习PHP先记住三件事：
 * 1. 变量以 $ 开头，变量名区分大小写。
 * 2. PHP是动态类型语言，但声明 strict_types=1 后，函数参数会严格检查类型。
 * 3. 比较优先使用 === 和 !==，避免隐式转换带来的误判。
 */

echo "========== 变量与类型 ==========\n";

$name = "zack";
$age = 20;
$score = 92.5;
$isStudent = true;
$profile = null;

echo gettype($name) . PHP_EOL;
echo gettype($age) . PHP_EOL;
echo gettype($score) . PHP_EOL;
echo gettype($isStudent) . PHP_EOL;
echo gettype($profile) . PHP_EOL;

//双引号会解析变量，单引号基本原样输出
echo "姓名：{$name}，年龄：{$age}" . PHP_EOL;
echo '姓名：{$name}，年龄：{$age}' . PHP_EOL;

//显式转换比依赖PHP猜类型更安全
$numberText = "30";
$number = (int) $numberText;
echo $number + 5 . PHP_EOL;

//NaN和INF属于float的特殊值，比较时要使用is_nan和is_infinite
$invalidNumber = sqrt(-1);
var_dump(is_nan($invalidNumber));


echo "\n========== 比较与真值 ==========\n";

//==会发生类型转换，===要求类型和值都相同
var_dump("5" == 5);
var_dump("5" === 5);

//以下值转成boolean时通常会被判断为false
$falseValues = [false, 0, 0.0, "", "0", [], null];

foreach ($falseValues as $value) {
    echo gettype($value) . "：" . (bool) $value . PHP_EOL;
}

//isset判断变量是否已设置且不是null
$emptyText = "";
$nullValue = null;
var_dump(isset($emptyText));
var_dump(isset($nullValue));
var_dump(empty($emptyText));
var_dump(empty($nullValue));

//??只处理null或者不存在的值，不会把0和""当成空
$inputScore = 0;
echo $inputScore ?? 60;
echo PHP_EOL;


echo "\n========== 条件语句 ==========\n";

function describeScore(int $score): string
{
    if ($score < 0 || $score > 100) {
        throw new RangeError("成绩必须在0到100之间");
    }

    //match适合“一个值对应一个结果”的分支，并且使用严格比较
    return match (true) {
        $score >= 90 => "优秀",
        $score >= 80 => "良好",
        $score >= 70 => "中等",
        $score >= 60 => "及格",
        default => "不及格",
    };
}

echo describeScore(92) . PHP_EOL;
echo describeScore(58) . PHP_EOL;


echo "\n========== 循环 ==========\n";

$total = 0;

for ($i = 1; $i <= 100; $i++) {
    if ($i % 3 !== 0) {
        continue;
    }
    if ($i % 5 === 0) {
        continue;
    }
    $total += $i;
}

echo "1到100中能被3整除但不能被5整除的数字之和：" . $total . PHP_EOL;

$languages = ["PHP", "JavaScript", "SQL"];

foreach ($languages as $index => $language) {
    echo "第" . ($index + 1) . "门语言：" . $language . PHP_EOL;
}

//小练习：
//1. 用while输出10到1。
//2. 用match写一个月份判断季节的程序。
//3. 解释"0" == false与"0" === false为什么结果不同。

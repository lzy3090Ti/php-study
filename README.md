# PHP Study

这个仓库原来只有一行 `echo` 练习。现在按照本科计算机类、软件工程类常见的 PHP Web 开发主线，补成一套可以逐课运行的学习代码，并加入一个不依赖框架的小项目。

PHP 语言仓库只能覆盖 Web 后端程序设计的核心部分。操作系统、计算机网络、数据库原理、数据结构、算法、软件工程等课程仍需要单独学习。本项目负责把 PHP 语言、HTTP、表单、会话、数据库、API、安全和工程结构串起来。

## 目录

```text
php-study/
├── demo01.php                  PHP第一条输出
├── lessons/
│   ├── 01-syntax.php           类型、运算符、条件、循环
│   ├── 02-functions-arrays.php 函数、闭包、数组处理
│   ├── 03-oop.php              类、接口、继承、枚举
│   ├── 04-http-forms.php       HTTP、表单、会话、XSS防护
│   ├── 05-database-pdo.php     PDO、预处理、事务
│   ├── 06-security.php         密码、CSRF、输入验证
│   └── 07-json-api.php         JSON API、状态码、错误响应
├── src/
│   ├── JsonStore.php           JSON文件存储与加锁
│   ├── CourseRepository.php    学习任务业务逻辑
│   └── helpers.php             转义、跳转、CSRF工具
├── public/index.php            可直接运行的小项目
├── tests/run.php               无框架自动测试
└── storage/                    小项目数据目录
```

## 环境要求

- PHP 8.1 或更高版本
- `mbstring` 扩展，用于中文字符长度校验
- PDO 与对应数据库扩展，学习数据库课程时需要
- Composer 可选，项目本身没有第三方依赖

检查版本：

```bash
php -v
```

## 按顺序运行

前三课和第六课适合在终端运行：

```bash
php demo01.php
php lessons/01-syntax.php
php lessons/02-functions-arrays.php
php lessons/03-oop.php
php lessons/06-security.php
```

运行测试：

```bash
php tests/run.php
```

启动表单和小项目：

```bash
php -S 127.0.0.1:8000 -t public
```

小项目地址是 <http://127.0.0.1:8000>。

表单课程可以通过另一个终端启动服务器后访问：

```bash
php -S 127.0.0.1:8001 -t .
```

然后打开 <http://127.0.0.1:8001/lessons/04-http-forms.php>。

## 小项目包含的能力

| 能力 | 实现位置 | 学习重点 |
| --- | --- | --- |
| 表单与请求方法 | `public/index.php` | `GET`读取，`POST`修改，提交后重定向 |
| 会话 | `helpers.php`、`public/index.php` | 闪存消息、CSRF令牌 |
| 输入校验 | `CourseRepository.php` | 去空格、范围、必填、异常 |
| 面向对象 | `src/*.php` | 接口边界、依赖注入、类型声明 |
| JSON存储 | `JsonStore.php` | 文件锁、JSON异常、原子写入思路 |
| 输出安全 | `helpers.php` | `htmlspecialchars`防止XSS |
| 自动测试 | `tests/run.php` | 正常路径和异常路径 |
| 错误日志 | `public/index.php` | 用户提示与内部日志分开 |

## 本科阶段课程对照

| 本科知识点 | 本仓库对应内容 | 还需要补充 |
| --- | --- | --- |
| 程序设计基础 | `01-syntax.php`、`02-functions-arrays.php` | 程序结构、调试、复杂度 |
| 面向对象程序设计 | `03-oop.php` | 设计模式、SOLID原则、依赖管理 |
| Web开发 | `04-http-forms.php`、`public/index.php` | HTTP、Cookie、Session、MVC |
| 数据库原理 | `05-database-pdo.php` | SQL、范式、索引、事务隔离级别 |
| 信息安全 | `06-security.php` | XSS、CSRF、SQL注入、文件上传 |
| 接口设计 | `07-json-api.php` | REST、认证、限流、版本控制 |
| 软件工程 | `tests/run.php`、目录结构 | Git、需求、CI、代码评审、部署 |

## 推荐学习顺序

### 第1周：语言基础

1. 运行每一课，先猜输出再执行。
2. 修改 `01-syntax.php` 中变量类型，观察严格比较与隐式转换。
3. 自己写一个循环，输出 1 到 100 中能被 3 整除但不能被 5 整除的数。
4. 解释 `isset`、`empty`、`null` 的区别。

### 第2周：函数和数组

1. 写 `average(array $scores): float`，空数组时抛异常。
2. 用 `usort` 按成绩降序排序，同时保持不修改原始数据。
3. 用闭包写一个计数器，验证闭包变量不会自动共享。
4. 把一段循环改写成 `array_map`、`array_filter` 和 `array_reduce`。

### 第3周：对象和HTTP

1. 给 `CourseRepository` 增加修改标题和修改预计时长的方法。
2. 给任务增加“分类”和“截止日期”。
3. 思考为什么当前使用JSON存储，什么情况下必须换成数据库。
4. 用浏览器开发者工具检查请求头、表单数据、响应状态码和Cookie。

### 第4周：数据库和安全

1. 安装MySQL或MariaDB，创建 `courses` 表。
2. 把 `CourseRepository` 改成依赖PDO的版本，但保留现有接口。
3. 所有查询必须使用预处理语句。
4. 给数据库操作增加事务，并处理唯一键冲突。
5. 完成登录功能：`password_hash`、`password_verify`、Session、退出登录。

### 第5周：接口和工程化

1. 完成课程任务的增删改查JSON API。
2. 正确使用 `200`、`201`、`400`、`404`、`405`、`422`、`500`。
3. 加入请求日志、错误日志和统一JSON错误格式。
4. 把测试扩展到接口层，验证状态码和响应体。
5. 写部署说明，解释为什么Web根目录只能是 `public/`。

## 结课项目

完成一个“课程学习记录系统”：

- 用户注册、登录、退出和密码哈希
- 课程分类、学习任务、完成状态和统计
- 使用数据库保存数据，所有SQL使用预处理
- 表单带CSRF防护，输出统一转义
- JSON API和网页界面共用业务层
- 至少15个自动测试
- README包含数据库建表、启动、测试和部署步骤

判定标准不是“功能看起来能用”，而是：刷新后数据正确、权限不能越界、恶意输入不会执行、数据库异常有日志、测试能重复运行。


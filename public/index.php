<?php

declare(strict_types=1);

namespace Study;

use InvalidArgumentException;
use Throwable;

require_once dirname(__DIR__) . "/src/helpers.php";
require_once dirname(__DIR__) . "/src/JsonStore.php";
require_once dirname(__DIR__) . "/src/CourseRepository.php";

session_start();

$store = new JsonStore(dirname(__DIR__) . "/storage/courses.json");
$repository = new CourseRepository($store);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verifyCsrfToken($_POST["csrf_token"] ?? null)) {
        http_response_code(419);
        exit("页面已过期，请刷新后重试");
    }

    try {
        $action = (string) ($_POST["action"] ?? "");
        $id = (string) ($_POST["id"] ?? "");

        switch ($action) {
            case "add":
                $repository->add(
                    (string) ($_POST["title"] ?? ""),
                    filter_var($_POST["minutes"] ?? null, FILTER_VALIDATE_INT) ?: 0,
                    (string) ($_POST["category"] ?? "other"),
                );
                break;
            case "toggle":
                $repository->toggle($id);
                break;
            case "delete":
                $repository->delete($id);
                break;
            default:
                throw new InvalidArgumentException("未知操作");
        }

        setFlash("操作已完成");
    } catch (InvalidArgumentException $error) {
        setFlash($error->getMessage());
    } catch (Throwable $error) {
        //日志留给开发者，页面只显示可理解的信息
        error_log($error->getMessage());
        setFlash("系统暂时无法完成操作，请稍后再试");
    }

    redirect("/");
}

$tasks = $repository->all();
$stats = $repository->statistics();
$flash = pullFlash();
$categories = [
    "language" => "语言基础",
    "web" => "Web开发",
    "database" => "数据库",
    "other" => "其他",
];
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Study Tasks</title>
    <style>
        :root {
            --ink: #192326;
            --muted: #617075;
            --paper: #f4f2eb;
            --surface: #fff;
            --line: #d7d4ca;
            --accent: #166c64;
            --danger: #9b3627;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--paper);
            color: var(--ink);
            font-family: "Avenir Next", "PingFang SC", Arial, sans-serif;
            line-height: 1.55;
        }
        header, main { width: min(980px, calc(100% - 32px)); margin: 0 auto; }
        header { padding: 38px 0 24px; }
        h1 {
            margin: 0;
            font-family: Georgia, "Songti SC", serif;
            font-size: clamp(2rem, 6vw, 3.6rem);
            font-weight: 500;
            line-height: 1.08;
        }
        header p { max-width: 660px; color: var(--muted); }
        main { padding-bottom: 58px; }
        .layout {
            display: grid;
            grid-template-columns: minmax(0, 1.6fr) minmax(250px, .8fr);
            gap: 20px;
            align-items: start;
        }
        section, aside {
            border: 1px solid var(--line);
            border-radius: 8px;
            background: var(--surface);
            padding: 20px;
        }
        h2 { margin: 0 0 16px; font-size: 1.08rem; }
        form.add-form {
            display: grid;
            grid-template-columns: 1fr 140px 130px auto;
            gap: 8px;
            align-items: end;
        }
        label { display: block; margin-bottom: 5px; font-size: .78rem; font-weight: 700; }
        input, select {
            width: 100%;
            border: 1px solid #b7bcb9;
            border-radius: 5px;
            background: #fff;
            padding: 9px 10px;
            color: var(--ink);
            font: inherit;
        }
        button {
            border: 0;
            border-radius: 5px;
            background: var(--accent);
            padding: 9px 13px;
            color: #fff;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }
        .plain {
            background: transparent;
            padding: 4px 6px;
            color: var(--muted);
            font-size: .8rem;
        }
        .plain:hover { color: var(--danger); }
        .flash {
            margin: 0 0 16px;
            border-left: 3px solid var(--accent);
            background: #edf6f4;
            padding: 10px 12px;
        }
        .list { display: grid; gap: 1px; margin: 18px 0 0; padding: 0; list-style: none; }
        .task {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto auto;
            gap: 10px;
            align-items: center;
            border-top: 1px solid #ece9e1;
            padding: 12px 0;
        }
        .task strong { display: block; overflow-wrap: anywhere; }
        .meta { color: var(--muted); font-size: .8rem; }
        .done strong { color: var(--muted); text-decoration: line-through; }
        .empty { margin-top: 18px; border-top: 1px solid #ece9e1; padding-top: 16px; color: var(--muted); }
        .stats { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1px; overflow: hidden; border: 1px solid var(--line); border-radius: 6px; background: var(--line); }
        .stat { background: #fbfaf7; padding: 14px 10px; text-align: center; }
        .stat strong { display: block; font-family: Georgia, serif; font-size: 1.55rem; font-weight: 500; }
        .stat span { color: var(--muted); font-size: .75rem; }
        .note { margin-top: 20px; border-left: 3px solid #a7711c; background: #fbf5e7; padding: 12px 14px; color: #5f4a26; font-size: .84rem; }
        @media (max-width: 760px) {
            .layout { grid-template-columns: 1fr; }
            form.add-form { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <header>
        <h1>PHP Study Tasks</h1>
        <p>这个页面把表单、Session、CSRF、业务逻辑、JSON存储和输出转义串在一起。下一步可以替换Repository，把数据迁移到MySQL。</p>
    </header>

    <main>
        <?php if ($flash !== null): ?>
            <p class="flash"><?= e($flash) ?></p>
        <?php endif; ?>

        <div class="layout">
            <section>
                <h2>添加学习任务</h2>
                <form class="add-form" method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="action" value="add">
                    <div>
                        <label for="title">任务标题</label>
                        <input id="title" name="title" required minlength="2" maxlength="120" placeholder="例如：完成PDO预处理练习">
                    </div>
                    <div>
                        <label for="minutes">预计分钟</label>
                        <input id="minutes" name="minutes" type="number" min="1" max="600" required>
                    </div>
                    <div>
                        <label for="category">分类</label>
                        <select id="category" name="category">
                            <?php foreach ($categories as $value => $label): ?>
                                <option value="<?= e($value) ?>"><?= e($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit">添加</button>
                </form>

                <ul class="list">
                    <?php foreach ($tasks as $task): ?>
                        <li class="task <?= !empty($task["completed"]) ? "done" : "" ?>">
                            <div>
                                <strong><?= e((string) ($task["title"] ?? "未命名任务")) ?></strong>
                                <span class="meta">
                                    <?= e($categories[$task["category"] ?? "other"] ?? "其他") ?>
                                    · <?= e((string) ($task["minutes"] ?? 0)) ?> 分钟
                                </span>
                            </div>
                            <form method="post">
                                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                <input type="hidden" name="action" value="toggle">
                                <input type="hidden" name="id" value="<?= e((string) ($task["id"] ?? "")) ?>">
                                <button class="plain" type="submit"><?= !empty($task["completed"]) ? "恢复" : "完成" ?></button>
                            </form>
                            <form method="post">
                                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= e((string) ($task["id"] ?? "")) ?>">
                                <button class="plain" type="submit">删除</button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <?php if ($tasks === []): ?>
                    <p class="empty">还没有学习任务。先添加一个能在今天完成的小目标。</p>
                <?php endif; ?>
            </section>

            <aside>
                <h2>学习概览</h2>
                <div class="stats">
                    <div class="stat"><strong><?= $stats["total"] ?></strong><span>全部</span></div>
                    <div class="stat"><strong><?= $stats["active"] ?></strong><span>待完成</span></div>
                    <div class="stat"><strong><?= $stats["completed"] ?></strong><span>已完成</span></div>
                    <div class="stat"><strong><?= $stats["minutes"] ?></strong><span>预计分钟</span></div>
                </div>
                <p class="note">业务层位于 <code>src/CourseRepository.php</code>。页面上所有用户数据都通过 <code>e()</code> 转义再输出。</p>
            </aside>
        </div>
    </main>
</body>
</html>

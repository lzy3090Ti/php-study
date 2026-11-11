<?php

declare(strict_types=1);

namespace Study;

use JsonException;
use RuntimeException;

//JSON存储适合课程练习和小型单机项目，不适合高并发生产系统
//这里重点学习文件锁、JSON异常和数据目录边界
final class JsonStore
{
    public function __construct(private readonly string $path)
    {
        $directory = dirname($this->path);
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new RuntimeException("无法创建数据目录：{$directory}");
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function read(): array
    {
        if (!is_file($this->path)) {
            return [];
        }

        $handle = fopen($this->path, "rb");
        if ($handle === false) {
            throw new RuntimeException("无法读取数据文件");
        }

        try {
            if (!flock($handle, LOCK_SH)) {
                throw new RuntimeException("无法锁定数据文件");
            }

            $contents = stream_get_contents($handle);
            if ($contents === false) {
                throw new RuntimeException("读取数据文件失败");
            }
            if (trim($contents) === "") {
                return [];
            }

            try {
                $data = json_decode($contents, true, 512, JSON_THROW_ON_ERROR);
            } catch (JsonException $error) {
                throw new RuntimeException("数据文件不是合法JSON", 0, $error);
            }

            if (!is_array($data)) {
                throw new RuntimeException("数据文件顶层必须是数组");
            }

            return $data;
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }

    /**
     * @param array<int, array<string, mixed>> $data
     */
    public function write(array $data): void
    {
        $handle = fopen($this->path, "c+b");
        if ($handle === false) {
            throw new RuntimeException("无法打开数据文件");
        }

        try {
            if (!flock($handle, LOCK_EX)) {
                throw new RuntimeException("无法独占锁定数据文件");
            }

            $json = json_encode(
                $data,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR,
            );

            if (ftruncate($handle, 0) === false || rewind($handle) === false) {
                throw new RuntimeException("无法清空数据文件");
            }
            if (fwrite($handle, $json . PHP_EOL) === false || !fflush($handle)) {
                throw new RuntimeException("写入数据文件失败");
            }
        } catch (JsonException $error) {
            throw new RuntimeException("数据无法转换为JSON", 0, $error);
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }
}

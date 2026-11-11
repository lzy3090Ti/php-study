<?php

declare(strict_types=1);

namespace Study;

//页面输出统一走这个函数，减少漏掉转义的机会
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

function redirect(string $location, int $status = 303): never
{
    header("Location: {$location}", true, $status);
    exit;
}

function csrfToken(): string
{
    if (!isset($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }

    return (string) $_SESSION["csrf_token"];
}

function verifyCsrfToken(?string $token): bool
{
    $sessionToken = $_SESSION["csrf_token"] ?? null;
    return is_string($sessionToken)
        && is_string($token)
        && hash_equals($sessionToken, $token);
}

function setFlash(string $message): void
{
    $_SESSION["flash"] = $message;
}

function pullFlash(): ?string
{
    $message = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);
    return is_string($message) ? $message : null;
}

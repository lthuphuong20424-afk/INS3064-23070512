<?php
// Le Thu Phuong | 23070512 | Homework 15 | 2026-12-06
namespace App\Core;
final class Csrf
{
    public static function token(): string
    {
        return $_SESSION['product_csrf'] ??= bin2hex(random_bytes(32));
    }
    public static function validate($submitted): bool
    {
        return is_string($submitted) && isset($_SESSION['product_csrf'])
            && hash_equals(self::token(), $submitted);
    }
    public static function enforce(): bool
    {
        if (self::validate($_POST['csrf'] ?? null)) return true;
        http_response_code(403);
        render('error', ['title'=>'403 Forbidden', 'message'=>'The security token is missing or invalid. Open a fresh form and try again.']);
        return false;
    }
}

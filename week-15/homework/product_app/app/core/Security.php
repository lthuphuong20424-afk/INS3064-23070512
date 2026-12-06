<?php
// Le Thu Phuong | 23070512 | Homework 15 | 2026-12-06
namespace App\Core;
final class Security
{
    public static function headers(): void
    {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('X-XSS-Protection: 1; mode=block');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        // Allow the specified jQuery CDN and local scripts; blob images are needed for the upload preview.
        header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; script-src 'self' https://code.jquery.com; img-src 'self' blob:; object-src 'none'; base-uri 'self'; frame-ancestors 'none'; form-action 'self'");
        header('Cache-Control: no-store');
    }
}

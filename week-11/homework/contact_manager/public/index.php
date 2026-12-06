<?php
// Le Thu Phuong | 23070512 | Homework 11 | 2026-12-06
// Front controller: all requests enter through this file.
error_reporting(E_ALL);
ini_set('display_errors', '0');
session_start();

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) return;
    $parts = explode('\\', substr($class, strlen($prefix)));
    if (count($parts) !== 2 || !in_array($parts[0], ['Core','Models','Controllers'], true)) return;
    $path = dirname(__DIR__) . '/app/' . strtolower($parts[0]) . '/' . $parts[1] . '.php';
    if (is_file($path)) require $path;
});

require dirname(__DIR__) . '/app/helpers.php';
$router = new App\Core\Router();
try {
    $router->dispatch();
} catch (PDOException $ex) {
    error_log('Circle MVC database error: ' . $ex->getMessage());
    $router->error(503, 'Database unavailable', 'Start MySQL in XAMPP, import setup.sql if needed, and check config/database.php.');
}

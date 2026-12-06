<?php
// Le Thu Phuong | 23070512 | Homework 11 | 2026-12-06
namespace App\Core;

use App\Controllers\ContactController;

final class Router
{
    private const ROUTES = [
        '/' => ['GET' => 'index'],
        '/create' => ['GET' => 'create'],
        '/store' => ['POST' => 'store'],
        '/edit' => ['GET' => 'edit'],
        '/update' => ['POST' => 'update'],
        '/delete' => ['GET' => 'delete', 'POST' => 'delete'],
    ];

    public function dispatch(): void
    {
        $route = $_GET['route'] ?? '/';
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        if (!is_string($route)) {
            $this->error(404, 'Page not found', 'The requested route does not exist.');
            return;
        }
        $route = '/' . trim($route, '/');
        if (!isset(self::ROUTES[$route])) {
            $this->error(404, 'Page not found', 'The requested route does not exist.');
            return;
        }
        if (!isset(self::ROUTES[$route][$method])) {
            header('Allow: ' . implode(', ', array_keys(self::ROUTES[$route])));
            $this->error(405, 'Method not allowed', 'Use the contact form to submit this action.');
            return;
        }
        $action = self::ROUTES[$route][$method];
        $controller = new ContactController();
        $controller->$action();
    }

    public function error(int $status, string $title, string $detail): void
    {
        http_response_code($status);
        $active = 'list';
        $template = dirname(__DIR__) . '/views/error.php';
        require dirname(__DIR__) . '/views/layout.php';
    }
}

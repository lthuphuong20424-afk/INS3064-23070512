<?php
// Le Thu Phuong | 23070512 | Homework 13 | 2026-12-06
namespace App\Core;
use App\Controllers\ProductController;
use App\Controllers\CategoryController;
use App\Controllers\AuthController;
use App\Models\UserModel;
use App\Controllers\UserController;
final class Router {
    private const ROUTES = [
        '/login' => [AuthController::class, ['GET'=>'login','POST'=>'authenticate']],
        '/register' => [AuthController::class, ['GET'=>'register','POST'=>'store']],
        '/logout' => [AuthController::class, ['POST'=>'logout']],
        '/profile' => [UserController::class, ['GET'=>'profile','POST'=>'updateEmail']],
        '/change-password' => [UserController::class, ['GET'=>'changePassword','POST'=>'updatePassword']],
        '/' => [ProductController::class, ['GET'=>'index']],
        '/products' => [ProductController::class, ['GET'=>'index']],
        '/products/show' => [ProductController::class, ['GET'=>'show']],
        '/products/create' => [ProductController::class, ['GET'=>'create']],
        '/products/store' => [ProductController::class, ['POST'=>'store']],
        '/products/edit' => [ProductController::class, ['GET'=>'edit']],
        '/products/update' => [ProductController::class, ['POST'=>'update']],
        '/products/delete' => [ProductController::class, ['GET'=>'confirmDelete','POST'=>'delete']],
        '/categories' => [CategoryController::class, ['GET'=>'index']],
        '/categories/create' => [CategoryController::class, ['GET'=>'create']],
        '/categories/store' => [CategoryController::class, ['POST'=>'store']],
        '/categories/edit' => [CategoryController::class, ['GET'=>'edit']],
        '/categories/update' => [CategoryController::class, ['POST'=>'update']],
        '/categories/delete' => [CategoryController::class, ['GET'=>'confirmDelete','POST'=>'delete']],
    ];
    public function dispatch(): void {
        $route = $_GET['route'] ?? '/'; $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        if (!is_string($route) || !isset(self::ROUTES[$route])) { not_found(); return; }
        [$class,$actions] = self::ROUTES[$route];
        if (!isset($actions[$method])) { http_response_code(405); header('Allow: '.implode(', ',array_keys($actions))); render('error',['title'=>'Method not allowed','message'=>'Please use the correct form to submit this action.']); return; }
        $public = in_array($route, ['/login','/register'], true);
        $loggedIn = Auth::check();
        if ($loggedIn) {
            $fresh = (new UserModel())->find((int)Auth::user()['id']);
            if (!$fresh) { Auth::logout(); $loggedIn = false; }
            else { $_SESSION['forma_user'] = $fresh; $_SESSION['username'] = $fresh['username']; }
        }
        if (!$public && !$loggedIn) { flash('Please sign in to continue.','warning'); redirect('/login'); }
        if ($public && $loggedIn) redirect();
        if ($method === 'POST') { if (empty($_POST) && (int)($_SERVER['CONTENT_LENGTH'] ?? 0)>0) { flash('The request is too large. Images must be 2 MB or smaller.','error'); redirect(); } verify_csrf(); }
        $controller = new $class(); $action=$actions[$method]; $controller->$action();
    }
}

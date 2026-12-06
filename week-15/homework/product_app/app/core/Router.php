<?php
// Le Thu Phuong | 23070512 | Homework 15 | 2026-12-06
namespace App\Core;
use App\Controllers\ProductController;
use App\Controllers\CategoryController;
use App\Controllers\AuthController;
use App\Models\UserModel;
use App\Controllers\UserController;
use App\Controllers\ApiController;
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
        if (is_string($route) && ($route === '/api' || str_starts_with($route, '/api/'))) { $this->api($route,$method); return; }
        // Every POST, even an unknown route, must pass CSRF before dispatch.
        if ($method === 'POST' && !Csrf::enforce()) return;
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
        if (!$public && !$loggedIn) { if (!isset($_SESSION['product_flash'])) flash('Please sign in to continue.','warning'); redirect('/login'); }
        if ($public && $loggedIn) redirect();
        $controller = new $class(); $action=$actions[$method]; $controller->$action();
    }
    private function api(string $route, string $method): void {
        // API errors are JSON, never HTML redirects. All writes require a valid CSRF token.
        if (in_array($method,['POST','DELETE'],true) && !Csrf::validate($_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['csrf'] ?? null)) {
            ApiController::respond(403,false,null,'Invalid security token. Refresh the page and try again.'); return;
        }
        if (!Auth::check()) { ApiController::respond(401,false,null,'Your session has expired. Sign in again.'); return; }
        $fresh=(new UserModel())->find((int)Auth::user()['id']);
        if (!$fresh) { Auth::logout(); ApiController::respond(401,false,null,'Sign in again.'); return; }
        $_SESSION['forma_user']=$fresh; $_SESSION['username']=$fresh['username'];
        $controller=new ApiController();
        if ($route==='/api/products') {
            if ($method==='GET') { $controller->index(); return; }
            if ($method==='POST') { $controller->store(); return; }
            header('Allow: GET, POST');
        } elseif ($route==='/api/categories') {
            if ($method==='GET') { $controller->categories(); return; }
            header('Allow: GET');
        } elseif (preg_match('~^/api/products/([1-9][0-9]*)$~D',$route,$m) && ($id=positive_id($m[1]))) {
            if ($method==='DELETE' || ($method==='POST' && ($_POST['_method']??null)==='DELETE')) { $controller->delete($id); return; }
            header('Allow: DELETE, POST');
        } else { ApiController::respond(404,false,null,'API endpoint not found.'); return; }
        ApiController::respond(405,false,null,'Method not allowed.');
    }
}

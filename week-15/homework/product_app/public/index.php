<?php
// Le Thu Phuong | 23070512 | Homework 15 | 2026-12-06
error_reporting(E_ALL);
ini_set('display_errors','0');
ini_set('session.use_strict_mode','1');
ini_set('session.use_only_cookies','1');
ini_set('session.gc_maxlifetime','43200');
session_name('FORMA_HW15');
session_set_cookie_params(['lifetime'=>0,'path'=>rtrim(str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')),'/').'/','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off','httponly'=>true,'samesite'=>'Lax']);
session_start();
spl_autoload_register(function(string $class): void {
    if (!preg_match('/^App\\\\(Core|Models|Controllers)\\\\([A-Za-z][A-Za-z0-9]*)$/D',$class,$m)) return;
    $path=dirname(__DIR__).'/app/'.strtolower($m[1]).'/'.$m[2].'.php';
    if(is_file($path)) require $path;
});
require dirname(__DIR__).'/app/helpers.php';
App\Core\Security::headers();
try { (new App\Core\Router())->dispatch(); }
catch (Throwable $ex) { error_log('Forma request failed: '.get_class($ex)); if (is_string($_GET['route'] ?? null) && str_starts_with($_GET['route'],'/api')) { App\Controllers\ApiController::respond(500,false,null,'Something went wrong. Please try again.'); return; } http_response_code($ex instanceof PDOException ? 503 : 500); render('error',['title'=>'Something went wrong','message'=>'The request could not be completed. Please try again or contact the administrator.']); }

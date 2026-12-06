<?php
// Le Thu Phuong | 23070512 | Homework 12 | 2026-12-06
error_reporting(E_ALL);
ini_set('display_errors','0');
session_start();
spl_autoload_register(function(string $class): void {
    if (!preg_match('/^App\\\\(Core|Models|Controllers)\\\\([A-Za-z][A-Za-z0-9]*)$/D',$class,$m)) return;
    $path=dirname(__DIR__).'/app/'.strtolower($m[1]).'/'.$m[2].'.php';
    if(is_file($path)) require $path;
});
require dirname(__DIR__).'/app/helpers.php';
try { (new App\Core\Router())->dispatch(); }
catch (Throwable $ex) { error_log('Forma: '.$ex->getMessage()); http_response_code($ex instanceof PDOException ? 503 : 500); render('error',['title'=>'Something went wrong','message'=>'Check MySQL, the imported schema and config/database.php, then try again.']); }

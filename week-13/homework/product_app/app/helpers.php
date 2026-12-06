<?php
// Le Thu Phuong | 23070512 | Homework 13 | 2026-12-06
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function input(array $source, string $key, string $default = ''): string { return is_string($source[$key] ?? null) ? trim($source[$key]) : $default; }
function length_of(string $v): int { $n = preg_match_all('/./us', $v); return $n === false ? PHP_INT_MAX : $n; }
function positive_id($v): ?int { $n = is_scalar($v) ? filter_var($v, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) : false; return $n === false ? null : $n; }
function url(string $route = '/', array $params = []): string { return 'index.php?' . http_build_query(['route'=>$route] + $params); }
function redirect(string $route = '/', array $params = []): void { header('Location: '.url($route,$params), true, 303); exit; }
function flash(string $message, string $type = 'success'): void { $_SESSION['product_flash'] = ['message'=>$message,'type'=>$type]; }
function csrf_token(): string { return $_SESSION['product_csrf'] ??= bin2hex(random_bytes(32)); }
function csrf_field(): void { echo '<input type="hidden" name="csrf" value="'.e(csrf_token()).'">'; }
function verify_csrf(): void { if (!hash_equals(csrf_token(),input($_POST,'csrf'))) { flash('Your form expired. Please try again.', 'error'); redirect(\App\Core\Auth::user() ? '/' : '/login'); } }
function field_error(array $errors,string $key): void { if(isset($errors[$key])) echo '<small class="field-error">'.e($errors[$key]).'</small>'; }
function money($v): string { return number_format((float)$v,2).' ₫'; }
function image_url($name): ?string { if (!is_string($name) || !preg_match('/^(?:sample-[0-9]+|[a-f0-9]{32})\.(?:jpg|png|gif)$/D',$name) || !is_file(dirname(__DIR__).'/public/uploads/'.$name)) return null; return 'uploads/'.rawurlencode($name); }
function render(string $view, array $context = []): void { extract($context, EXTR_SKIP); $template=__DIR__.'/views/'.$view.'.php'; require __DIR__.'/views/layout.php'; }
function not_found(): void { http_response_code(404); render('error',['title'=>'Not found','message'=>'This record does not exist or has been removed.']); }

function password_input(string $key): string { return is_string($_POST[$key] ?? null) ? $_POST[$key] : ''; }
function valid_email(string $email): bool { return strlen($email)<=100 && filter_var($email,FILTER_VALIDATE_EMAIL)!==false; }
function valid_password(string $password): bool { return length_of($password)>=8 && length_of($password)!==PHP_INT_MAX && strlen($password)<=72 && !str_contains($password,"\0"); }

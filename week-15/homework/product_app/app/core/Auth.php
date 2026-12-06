<?php
// Le Thu Phuong | 23070512 | Homework 15 | 2026-12-06
namespace App\Core;
use App\Models\UserModel;
final class Auth
{
    private const COOKIE = 'remember_me';
    private const DURATION = 2592000; // 30 days.
    public static function user(): ?array { return $_SESSION['forma_user'] ?? null; }
    public static function check(): bool
    {
        if (self::user() !== null) {
            $now = time();
            if ($now - (int)($_SESSION['last_activity'] ?? 0) >= 1800 || $now - (int)($_SESSION['login_at'] ?? 0) >= 43200) {
                self::logout();
                flash('Your session expired. Please sign in again.', 'warning');
                return false;
            }
            $_SESSION['last_activity'] = $now;
            return true;
        }
        return self::validateRememberMe();
    }
    public static function verifyLogin(string $identifier, string $password, bool $remember): array
    {
        $user = null;
        // REMOTE_ADDR is supplied by the server; never trust client forwarding headers.
        $ip = (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown');
        $result = RateLimiter::attempt($ip, static function () use ($identifier, $password, &$user): bool {
            $model = new UserModel();
            $user = strlen($identifier)<=100 && $identifier!=='' ? (str_contains($identifier,'@') ? $model->findByEmail(strtolower($identifier)) : $model->findByUsername($identifier)) : null;
            return $user && $password!=='' && strlen($password)<=72 && !str_contains($password,"\0") && password_verify($password,$user['password']);
        });
        if ($result['success']) {
            if ($remember) self::rememberMe((int)$user['id']); else self::forgetRememberMe((int)$user['id']);
            self::login($user);
        }
        return $result;
    }
    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION = ['login_at'=>time(), 'last_activity'=>time(), 'user_id'=>(int)$user['id'], 'username'=>$user['username'], 'forma_user'=>[
            'id'=>(int)$user['id'], 'username'=>$user['username'], 'email'=>$user['email'], 'created_at'=>$user['created_at']
        ]];
    }
    private static function cookie(string $value, int $expires): void
    {
        $params = session_get_cookie_params();
        setcookie(self::COOKIE,$value,['expires'=>$expires,'path'=>$params['path'],'secure'=>$params['secure'],'httponly'=>true,'samesite'=>'Lax']);
        if ($value === '') unset($_COOKIE[self::COOKIE]);
    }
    public static function rememberMe(int $id): void
    {
        $token = bin2hex(random_bytes(32)); $expires = time()+self::DURATION;
        (new UserModel())->setRememberToken($id,hash('sha256',$token),gmdate('Y-m-d H:i:s',$expires));
        self::cookie($token,$expires);
    }
    public static function forgetRememberMe(int $id): void
    {
        (new UserModel())->setRememberToken($id,null,null); self::cookie('',time()-3600);
    }
    public static function validateRememberMe(): bool
    {
        $token = $_COOKIE[self::COOKIE] ?? null;
        if ($token === null) return false;
        if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/D',$token)) { self::cookie('',time()-3600); return false; }
        $hash = hash('sha256',$token); $model = new UserModel(); $user = $model->findByRememberToken($hash);
        if (!$user || !hash_equals($user['remember_token'],$hash)) { self::cookie('',time()-3600); return false; }
        // Rotate after automatic login; retain the original expiry (not a sliding lifetime).
        $expires = strtotime($user['remember_expires_at'].' UTC');
        if (!$expires || $expires <= time()) { self::cookie('',time()-3600); return false; }
        $new = bin2hex(random_bytes(32));
        if (!$model->rotateRememberToken((int)$user['id'],$hash,hash('sha256',$new),gmdate('Y-m-d H:i:s',$expires))) { self::cookie('',time()-3600); return false; }
        self::login($user); self::cookie($new,$expires); return true;
    }
    public static function logout(): void
    {
        if ($user = self::user()) self::forgetRememberMe((int)$user['id']);
        else self::cookie('',time()-3600);
        $_SESSION = [];
        $params = session_get_cookie_params();
        setcookie(session_name(),'', ['expires'=>time()-3600,'path'=>$params['path'],'secure'=>$params['secure'],'httponly'=>true,'samesite'=>'Lax']);
        session_destroy();
        unset($_COOKIE[session_name()]); session_id('');
        // A new anonymous session holds only the one-time logout message.
        session_start();
    }
}

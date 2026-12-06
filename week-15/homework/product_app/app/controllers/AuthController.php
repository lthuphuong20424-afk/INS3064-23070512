<?php
// Le Thu Phuong | 23070512 | Homework 15 | 2026-12-06
namespace App\Controllers;
use App\Core\Auth;
use App\Models\UserModel;
final class AuthController
{
    public function login(): void { $this->form('login'); }
    public function register(): void { $this->form('register'); }
    private function form(string $type, array $data = [], array $errors = []): void
    {
        render('auth/'.$type,['title'=>$type==='login'?'Sign in':'Create account','data'=>$data,'errors'=>$errors]);
    }
    public function authenticate(): void
    {
        $identifier = input($_POST,'identifier'); $password = password_input('password');
        $remember = ($_POST['remember_me'] ?? '') === '1'; $data = compact('identifier','remember');
        $result = Auth::verifyLogin($identifier, $password, $remember);
        if ($result['retry_after'] > 0) {
            http_response_code(429);
            header('Retry-After: '.(int)$result['retry_after']);
            $minutes = (int)ceil($result['retry_after']/60);
            $this->form('login',$data,['general'=>'Too many login attempts. Please try again in '.$minutes.' minute(s).']);
            return;
        }
        if (!$result['success']) {
            $this->form('login',$data,['general'=>'Username, email or password is incorrect.']); return;
        }
        flash('Welcome back, '.Auth::user()['username'].'.'); redirect();
    }
    public function store(): void
    {
        $data = ['username'=>input($_POST,'username'),'email'=>strtolower(input($_POST,'email'))];
        $password = password_input('password'); $confirmation = password_input('password_confirmation'); $errors=[];
        if (!preg_match('/^[A-Za-z0-9_.-]{1,50}$/D',$data['username'])) $errors['username']='Use 1–50 letters, numbers, dots, underscores or hyphens.';
        if (!valid_email($data['email'])) $errors['email']='Enter a valid email address (up to 100 characters).';
        if (!valid_password($password)) $errors['password']='Use at least 8 characters and at most 72 bytes.';
        if ($password !== $confirmation) $errors['password_confirmation']='Passwords must match.';
        if ($errors) { $this->form('register',$data,$errors); return; }
        $model = new UserModel();
        if ($model->findByUsername($data['username'])) $errors['username']='This username is already taken.';
        if ($model->findByEmail($data['email'])) $errors['email']='This email is already registered.';
        if ($errors) { $this->form('register',$data,$errors); return; }
        try { $model->create($data['username'],$data['email'],password_hash($password,PASSWORD_DEFAULT)); }
        catch (\PDOException $ex) { if ((string)$ex->getCode()==='23000') { $this->form('register',$data,['general'=>'Username or email is already registered.']); return; } throw $ex; }
        flash('Account created. Sign in to your workspace.'); redirect('/login');
    }
    public function logout(): void { Auth::logout(); flash('You have been signed out.'); redirect('/login'); }
}

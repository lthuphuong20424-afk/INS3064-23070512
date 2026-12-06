<?php
// Le Thu Phuong | 23070512 | Homework 14 | 2026-12-06
namespace App\Controllers;
use App\Core\Auth;
use App\Models\UserModel;
final class UserController
{
    public function profile(): void { $this->profileView(Auth::user()['email']); }
    private function profileView(string $email,array $errors=[]): void
    {
        render('user/profile',['title'=>'My account','active'=>'profile','account'=>Auth::user(),'email'=>$email,'errors'=>$errors]);
    }
    public function updateEmail(): void
    {
        $id=(int)Auth::user()['id']; $email=strtolower(input($_POST,'email')); $model=new UserModel();
        if (!valid_email($email)) { $this->profileView($email,['email'=>'Enter a valid email address (up to 100 characters).']); return; }
        $existing=$model->findByEmail($email);
        if ($existing && (int)$existing['id']!==$id) { $this->profileView($email,['email'=>'This email is already registered.']); return; }
        try { $model->updateEmail($id,$email); }
        catch (\PDOException $ex) { if ((string)$ex->getCode()==='23000') { $this->profileView($email,['email'=>'This email is already registered.']); return; } throw $ex; }
        $_SESSION['forma_user']['email']=$email; flash('Email updated successfully.'); redirect('/profile');
    }
    public function changePassword(): void { $this->passwordView(); }
    private function passwordView(array $errors=[]): void { render('user/change-password',['title'=>'Change password','active'=>'profile','errors'=>$errors]); }
    public function updatePassword(): void
    {
        $id=(int)Auth::user()['id']; $current=password_input('current_password'); $new=password_input('new_password'); $confirm=password_input('password_confirmation');
        $model=new UserModel(); $user=$model->credentials($id); $errors=[];
        if (!$user || $current==='' || strlen($current)>72 || str_contains($current,"\0") || !password_verify($current,$user['password'])) $errors['current_password']='Current password is incorrect.';
        if (!valid_password($new)) $errors['new_password']='Use at least 8 characters and at most 72 bytes.';
        if ($new!==$confirm) $errors['password_confirmation']='Passwords must match.';
        if ($errors) { $this->passwordView($errors); return; }
        $model->updatePassword($id,password_hash($new,PASSWORD_DEFAULT)); Auth::forgetRememberMe($id);
        session_regenerate_id(true); unset($_SESSION['product_csrf']); flash('Password changed. Your remembered login has been revoked.'); redirect('/profile');
    }
}

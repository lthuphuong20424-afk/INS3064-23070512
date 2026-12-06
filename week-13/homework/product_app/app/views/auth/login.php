<div class="eyebrow">MEMBER ACCESS</div><h1>Welcome back<span>.</span></h1><p class="auth-intro">Enter your credentials to open your workspace.</p>
<?php if(isset($errors['general'])): ?><div class="flash error" role="alert"><?=e($errors['general'])?></div><?php endif; ?>
<form class="auth-form" method="post" action="<?=e(url('/login'))?>"><?php csrf_field(); ?>
<label>Username or email<input name="identifier" value="<?=e($data['identifier']??'')?>" autocomplete="username" required maxlength="100" placeholder="Username or email"></label>
<label>Password<input type="password" name="password" autocomplete="current-password" required placeholder="Enter your password"></label>
<label class="remember"><input type="checkbox" name="remember_me" value="1" <?=!empty($data['remember'])?'checked':''?>> <span>Remember me for 30 days</span></label>
<button class="button primary" type="submit">Sign in →</button></form>
<p class="auth-switch">New to Forma? <a href="<?=e(url('/register'))?>">Create an account</a></p><p class="auth-note">Private workspace · Secure session authentication</p>

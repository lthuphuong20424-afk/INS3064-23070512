<div class="eyebrow">JOIN THE STUDIO</div><h1>Create account<span>.</span></h1><p class="auth-intro">Start managing your collection in a secure workspace.</p>
<?php if(isset($errors['general'])): ?><div class="flash error" role="alert"><?=e($errors['general'])?></div><?php endif; ?>
<form class="auth-form" method="post" action="<?=e(url('/register'))?>"><?php csrf_field(); ?>
<label>Username<input name="username" autocomplete="username" value="<?=e($data['username']??'')?>" maxlength="50" required><?php field_error($errors,'username'); ?></label>
<label>Email address<input type="email" name="email" autocomplete="email" value="<?=e($data['email']??'')?>" maxlength="100" required><?php field_error($errors,'email'); ?></label>
<label>Password<input type="password" name="password" autocomplete="new-password" minlength="8" required><?php field_error($errors,'password'); ?></label>
<label>Confirm password<input type="password" name="password_confirmation" autocomplete="new-password" required><?php field_error($errors,'password_confirmation'); ?></label>
<button class="button primary" type="submit">Create account →</button></form><p class="auth-switch">Already a member? <a href="<?=e(url('/login'))?>">Sign in</a></p>

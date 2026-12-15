<?php
$pageTitle='Reset password';require_once __DIR__.'/includes/header.php';
$message='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $message='For local demonstrations, password recovery should be configured with an SMTP provider. No account was changed.';
}
?>
<section class="auth-page"><div class="auth-shell"><span class="eyebrow" style="color:var(--dusty-coral)">Account recovery</span><h1>Reset password</h1><p>Enter the email associated with your account.</p><?php if($message):?><div class="alert alert-success"><?=e($message)?></div><?php endif;?><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><div class="field"><label for="email">Email address</label><input id="email" type="email" name="email" required></div><div class="form-actions"><a class="text-button" href="<?=e(base_url('login.php'))?>">Back to sign in</a><button class="btn btn-primary" type="submit">Request reset</button></div></form></div></section>
<?php require_once __DIR__.'/includes/footer.php';?>

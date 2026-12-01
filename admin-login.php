<?php
require_once __DIR__.'/includes/functions.php';
$signedIn=current_user();
if($signedIn&&$signedIn['status']==='active'&&$signedIn['role']==='admin')redirect('admin.php');
if($signedIn){flash('error','Administrator access is required.');redirect('dashboard.php');}
$errors=[];$email='';$locked=(int)($_SESSION['admin_lock_until']??0)>time();if($locked)$errors[]='Too many unsuccessful attempts. Please wait before trying again.';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!csrf_valid())$errors[]='Your form expired. Reload and try again.';
 elseif($locked)$errors[]='Too many unsuccessful attempts. Please wait before trying again.';
 else{
  $email=strtolower(trim((string)($_POST['email']??'')));$password=(string)($_POST['password']??'');
  $user=null;if(filter_var($email,FILTER_VALIDATE_EMAIL)){$query=db()->prepare('SELECT id,first_name,email,password_hash,role,status,last_login FROM users WHERE email=?');$query->execute([$email]);$user=$query->fetch();}
  if($user&&$user['role']==='admin'&&$user['status']==='active'&&password_verify($password,$user['password_hash'])){
   session_regenerate_id(true);unset($_SESSION['admin_login_attempts'],$_SESSION['admin_lock_until'],$_SESSION['login_attempts'],$_SESSION['lock_until']);$_SESSION['user_id']=(int)$user['id'];$_SESSION['last_activity']=time();$_SESSION['admin_session']=true;
   if(password_needs_rehash($user['password_hash'],PASSWORD_DEFAULT))db()->prepare('UPDATE users SET password_hash=? WHERE id=?')->execute([password_hash($password,PASSWORD_DEFAULT),$user['id']]);
   db()->prepare('UPDATE users SET last_login=NOW(),login_count=login_count+1 WHERE id=?')->execute([$user['id']]);redirect('admin.php');
  }
  $_SESSION['admin_login_attempts']=(int)($_SESSION['admin_login_attempts']??0)+1;
  if($_SESSION['admin_login_attempts']>=MAX_LOGIN_ATTEMPTS){$_SESSION['admin_lock_until']=time()+LOCKOUT_SECONDS;$_SESSION['admin_login_attempts']=0;$locked=true;}
  $errors[]='The email or password is incorrect.';
 }
}
$pageTitle='Administrator sign in';require __DIR__.'/includes/header.php';
?>
<section class="auth-layout"><div class="auth-aside auth-aside-login"><p class="eyebrow">Django Girls Sierra Leone</p><h1>Welcome back, administrator.</h1><p>Sign in to manage members, events, learning resources and community activity.</p><div class="quote-card"><span>✦</span><p>Learn together. Build with confidence. Share what you know.</p></div></div><div class="auth-card"><h2>Administrator sign in</h2><p class="muted">Use your active administrator account.</p><?php if($errors):?><div class="alert alert-error" role="alert"><ul><?php foreach($errors as $error):?><li><?=e($error)?></li><?php endforeach;?></ul></div><?php endif;?><form method="post" action="admin-login.php"><?=csrf_field()?><div class="field"><label for="email">Admin email</label><input id="email" name="email" type="email" maxlength="190" value="<?=e($email)?>" autocomplete="username" required autofocus <?=$locked?'disabled':''?>></div><div class="field"><label for="admin-password">Password</label><div class="password-control"><input id="admin-password" name="password" type="password" autocomplete="current-password" required <?=$locked?'disabled':''?>><button class="password-toggle" type="button" aria-controls="admin-password" aria-pressed="false">Show</button></div></div><button type="submit" class="btn btn-block" <?=$locked?'disabled':''?>>Sign in to administration</button></form><p class="center muted"><a href="login.php">Return to member sign in</a></p></div></section>
<script>document.querySelectorAll('.password-toggle').forEach(button=>button.addEventListener('click',()=>{const input=document.getElementById(button.getAttribute('aria-controls'));const reveal=input.type==='password';input.type=reveal?'text':'password';button.textContent=reveal?'Hide':'Show';button.setAttribute('aria-pressed',String(reveal));}));</script>
<?php require __DIR__.'/includes/footer.php';?>

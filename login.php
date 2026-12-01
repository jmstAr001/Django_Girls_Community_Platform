<?php
require_once __DIR__.'/includes/functions.php';require_guest();$errors=[];$email='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $locked=(int)($_SESSION['lock_until']??0)>time();
 if(!csrf_valid())$errors[]='Your form expired. Reload and try again.';
 elseif($locked)$errors[]='Too many unsuccessful attempts. Please wait before trying again.';
 else{$email=strtolower(trim((string)($_POST['email']??'')));$password=(string)($_POST['password']??'');$q=db()->prepare('SELECT * FROM users WHERE email=?');$q->execute([$email]);$user=$q->fetch();
  if($user&&$user['status']==='active'&&password_verify($password,$user['password_hash'])){session_regenerate_id(true);unset($_SESSION['login_attempts'],$_SESSION['lock_until']);if(password_needs_rehash($user['password_hash'],PASSWORD_DEFAULT))db()->prepare('UPDATE users SET password_hash=? WHERE id=?')->execute([password_hash($password,PASSWORD_DEFAULT),$user['id']]);db()->prepare('UPDATE users SET last_login=NOW(),login_count=login_count+1 WHERE id=?')->execute([$user['id']]);$_SESSION['user_id']=(int)$user['id'];$_SESSION['last_activity']=time();$_SESSION['previous_login']=$user['last_login'];if($user['role']==='admin'){$_SESSION['admin_session']=true;redirect('admin.php');}flash('success','Welcome back, '.$user['first_name'].'.');redirect('dashboard.php');}
  $_SESSION['login_attempts']=(int)($_SESSION['login_attempts']??0)+1;if($_SESSION['login_attempts']>=MAX_LOGIN_ATTEMPTS){$_SESSION['lock_until']=time()+LOCKOUT_SECONDS;$_SESSION['login_attempts']=0;}$errors[]='The email or password is incorrect.';
 }
}
$pageTitle='Log in';require __DIR__.'/includes/header.php';
?>
<section class="auth-layout"><div class="auth-aside auth-aside-login"><p class="eyebrow">Your community is here</p><h1>Keep learning together.</h1><p>Return to your dashboard for events, tutorials, discussions and your next step.</p><div class="quote-card"><span>“</span><p>Every great developer started by being curious.</p></div></div><div class="auth-card"><h2>Welcome back</h2><p class="muted">Log in to your member space.</p><?php if($errors):?><div class="alert alert-error"><ul><?php foreach($errors as $error):?><li><?=e($error)?></li><?php endforeach;?></ul></div><?php endif;?><form method="post" action="login.php"><?=csrf_field()?><div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" value="<?=e($email)?>" autocomplete="email" required autofocus></div><div class="field"><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required></div><button type="submit" class="btn btn-block">Log in</button></form><p class="center muted">New to the community? <a href="register.php">Create an account</a></p><p class="center muted"><a href="admin-login.php">Administrator sign in</a></p></div></section>
<?php require __DIR__.'/includes/footer.php';?>

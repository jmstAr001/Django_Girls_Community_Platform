<?php
require_once __DIR__.'/includes/functions.php'; require_guest();
$errors=[]; $old=['first_name'=>'','last_name'=>'','email'=>'','interests'=>''];
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!csrf_valid())$errors[]='Your form expired. Please try again.';
 else{
  foreach($old as $k=>$_)$old[$k]=trim((string)($_POST[$k]??''));
  $password=(string)($_POST['password']??'');$confirm=(string)($_POST['confirm_password']??'');
  $name='/^[\p{L}][\p{L} \'-]{0,58}$/u';
  if(!preg_match($name,$old['first_name']))$errors[]='Enter a valid first name.';
  if(!preg_match($name,$old['last_name']))$errors[]='Enter a valid last name.';
  $old['email']=strtolower($old['email']); if(!filter_var($old['email'],FILTER_VALIDATE_EMAIL)||strlen($old['email'])>190)$errors[]='Enter a valid email address.';
  if(strlen($password)<8||!preg_match('/[A-Za-z]/',$password)||!preg_match('/\d/',$password))$errors[]='Use at least 8 characters, including a letter and a number.';
  if($password!==$confirm)$errors[]='The passwords do not match.';
  if(!$errors){try{$q=db()->prepare('INSERT INTO users(first_name,last_name,email,password_hash,interests) VALUES(?,?,?,?,?)');$q->execute([$old['first_name'],$old['last_name'],$old['email'],password_hash($password,PASSWORD_DEFAULT),$old['interests']]);flash('success','Your account is ready. Sign in to meet the community.');redirect('login.php');}catch(PDOException $e){$errors[]=$e->getCode()==='23000'?'An account with that email already exists.':'Registration could not be completed. Please try again.';}}
 }
}
$pageTitle='Join';require __DIR__.'/includes/header.php';
?>
<section class="auth-layout"><div class="auth-aside"><p class="eyebrow">Start where you are</p><h1>Make room for your next idea.</h1><p>Join learners and developers sharing skills, asking questions and building a stronger local tech community.</p><ul class="check-list"><li>Save your learning progress</li><li>Find workshops and mentors</li><li>Meet people building in Sierra Leone</li></ul></div><div class="auth-card"><h2>Create your account</h2><p class="muted">It takes about a minute.</p><?php if($errors):?><div class="alert alert-error"><ul><?php foreach($errors as $error):?><li><?=e($error)?></li><?php endforeach;?></ul></div><?php endif;?>
<form method="post" action="register.php"><?=csrf_field()?><div class="row"><div class="field"><label for="first_name">First name</label><input id="first_name" name="first_name" type="text" maxlength="60" value="<?=e($old['first_name'])?>" autocomplete="given-name" required></div><div class="field"><label for="last_name">Last name</label><input id="last_name" name="last_name" type="text" maxlength="60" value="<?=e($old['last_name'])?>" autocomplete="family-name" required></div></div><div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" maxlength="190" value="<?=e($old['email'])?>" autocomplete="email" required></div><div class="field"><label for="interests">What would you like to learn?</label><input id="interests" name="interests" type="text" maxlength="500" value="<?=e($old['interests'])?>" placeholder="Python, web design, databases"></div><div class="field"><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required><small>At least 8 characters, with a letter and a number.</small></div><div class="field"><label for="confirm_password">Confirm password</label><input id="confirm_password" name="confirm_password" type="password" autocomplete="new-password" required></div><button class="btn btn-block" type="submit">Create account</button></form><p class="center muted">Already a member? <a href="login.php">Log in</a></p></div></section>
<?php require __DIR__.'/includes/footer.php';?>

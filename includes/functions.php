<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/db.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>!empty($_SERVER['HTTPS']),'httponly'=>true,'samesite'=>'Lax']);
    session_start();
}
if (isset($_SESSION['user_id'], $_SESSION['last_activity']) && time() - (int)$_SESSION['last_activity'] > SESSION_IDLE_TIMEOUT) {
    $_SESSION = []; session_regenerate_id(true); $_SESSION['flash'][]=['type'=>'info','message'=>'Your session expired. Please log in again.'];
}
if (isset($_SESSION['user_id'])) $_SESSION['last_activity'] = time();
function e(?string $v): string { return htmlspecialchars($v ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function flash(string $type,string $message): void { $_SESSION['flash'][]=['type'=>$type,'message'=>$message]; }
function get_flashes(): array { $v=$_SESSION['flash']??[]; unset($_SESSION['flash']); return $v; }
function redirect(string $path): never { header('Location: '.$path); exit; }
function csrf_token(): string { if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="'.e(csrf_token()).'">'; }
function csrf_valid(): bool { return isset($_POST['csrf'],$_SESSION['csrf']) && hash_equals($_SESSION['csrf'],(string)$_POST['csrf']); }
function require_post(): void { if($_SERVER['REQUEST_METHOD']!=='POST'||!csrf_valid()){ http_response_code(400); exit('Invalid request. Return to the form and try again.'); } }
function is_logged_in(): bool { return isset($_SESSION['user_id']); }
function current_user(): ?array { static $loaded=false,$user=null; if(!is_logged_in())return null; if(!$loaded){$q=db()->prepare('SELECT id,first_name,last_name,email,role,bio,interests,profile_image,is_mentor,status,created_at,last_login,login_count FROM users WHERE id=?');$q->execute([$_SESSION['user_id']]);$user=$q->fetch()?:null;$loaded=true;} return $user; }
function require_login(): void { if(!is_logged_in()) { flash('error','Please log in to continue.'); redirect('login.php'); } $u=current_user(); if(!$u||$u['status']!=='active'){ $_SESSION=[];session_regenerate_id(true);flash('error','This account is unavailable. Contact an administrator.');redirect('login.php'); } }
function require_guest(): void { if(is_logged_in())redirect('dashboard.php'); }
function require_admin(): void { if(!is_logged_in()){ flash('error','Administrator sign-in is required.'); redirect('admin-login.php'); } $u=current_user(); if(!$u||$u['status']!=='active'){ $_SESSION=[];session_regenerate_id(true);flash('error','This account is unavailable. Contact an administrator.');redirect('admin-login.php'); } if($u['role']!=='admin'){ flash('error','Administrator access is required.');redirect('dashboard.php'); } }
function initials(array $u): string { return strtoupper(mb_substr($u['first_name']??'?',0,1).mb_substr($u['last_name']??'',0,1)); }
function upload_profile_image(string $field): ?string {
    if(empty($_FILES[$field]['name']))return null;
    if($_FILES[$field]['error']!==UPLOAD_ERR_OK || $_FILES[$field]['size']>2*1024*1024) throw new RuntimeException('Choose an image under 2 MB.');
    $info=@getimagesize($_FILES[$field]['tmp_name']); if(!$info)throw new RuntimeException('The profile picture must be a valid image.');
    $ext=match($info['mime']){'image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp',default=>null}; if(!$ext)throw new RuntimeException('Use a JPG, PNG or WebP image.');
    $dir=__DIR__.'/../uploads/profiles'; if(!is_dir($dir)&&!mkdir($dir,0755,true))throw new RuntimeException('Upload folder is not available.');
    $name=bin2hex(random_bytes(16)).'.'.$ext; if(!move_uploaded_file($_FILES[$field]['tmp_name'],$dir.'/'.$name))throw new RuntimeException('Image upload failed.'); return 'uploads/profiles/'.$name;
}
function page_heading(string $title,string $description=''): void { echo '<div class="page-heading"><div><p class="eyebrow">Django Girls Sierra Leone</p><h1>'.e($title).'</h1>'.($description?'<p class="muted">'.e($description).'</p>':'').'</div></div>'; }
function format_date(?string $date,string $format='D, j M Y · H:i'): string { return $date?date($format,strtotime($date)):'Not available'; }

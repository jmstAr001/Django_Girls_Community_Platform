<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once __DIR__.'/includes/functions.php';
function prompt(string $label):string{echo $label;return trim((string)fgets(STDIN));}
echo "Create or promote an administrator account\n";
$email=strtolower(prompt('Administrator email: '));
if(!filter_var($email,FILTER_VALIDATE_EMAIL)){fwrite(STDERR,"A valid email address is required.\n");exit(1);}
$q=db()->prepare('SELECT id FROM users WHERE email=?');$q->execute([$email]);$id=$q->fetchColumn();
if($id){db()->prepare('UPDATE users SET role="admin",status="active" WHERE id=?')->execute([$id]);echo "Existing member promoted to administrator.\n";}
else{$first=prompt('First name: ');$last=prompt('Last name: ');$password=prompt('Password (8+ characters, letter and number): ');if($first===''||$last===''||strlen($password)<8||!preg_match('/[A-Za-z]/',$password)||!preg_match('/\d/',$password)){fwrite(STDERR,"A first name, last name and compliant password are required.\n");exit(1);}db()->prepare('INSERT INTO users(first_name,last_name,email,password_hash,role) VALUES(?,?,?,? ,"admin")')->execute([$first,$last,$email,password_hash($password,PASSWORD_DEFAULT)]);echo "Administrator account created.\n";}

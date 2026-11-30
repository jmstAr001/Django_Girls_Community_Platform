<?php
require_once __DIR__.'/functions.php';
$pageTitle=$pageTitle??'Community'; $me=current_user();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="description" content="Learn, connect and grow with Django Girls Sierra Leone."><title><?=e($pageTitle)?> | <?=e(APP_NAME)?></title><link rel="stylesheet" href="assets/css/style.css"></head><body>
<header class="site-header"><div class="container header-inner"><a class="brand" href="index.php"><img src="assets/img/djangogirls-logo.jpg" alt="Django Girls"><span><strong>Django Girls</strong><small>Sierra Leone</small></span></a>
<nav class="nav" aria-label="Main navigation"><a href="index.php">Home</a><?php if($me): ?><a href="dashboard.php">Dashboard</a><a href="events.php">Events</a><a href="resources.php">Resources</a><a href="community.php">Community</a><a href="profile.php">Profile</a><?php if($me['role']==='admin'): ?><a href="admin.php">Admin</a><?php endif; ?><form action="logout.php" method="post" class="inline-form"><?=csrf_field()?><button class="btn btn-small btn-outline" type="submit">Log out</button></form><?php else: ?><a href="login.php">Log in</a><a class="btn btn-small" href="register.php">Join the community</a><?php endif; ?></nav></div></header>
<main class="container">
<?php foreach(get_flashes() as $f): ?><div class="alert alert-<?=e($f['type'])?>" role="status"><?=e($f['message'])?></div><?php endforeach; ?>

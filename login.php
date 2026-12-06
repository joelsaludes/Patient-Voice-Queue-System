<?php
require __DIR__.'/core.php';
if(current_user()){header('Location: dashboard.php');exit;}
try{$needsSetup=(int)q('SELECT COUNT(*) FROM users')->fetchColumn()===0;}catch(Throwable $e){http_response_code(503);exit('Database unavailable. Create havila_queue and import schema.sql, then check core.php.');}
page_start($needsSetup?'Create administrator':'Sign in');
?>
<section class="auth-card"><img src="assets/images/logo.png" alt="Havilah Polymedic" onerror="this.style.display='none'"><h1><?= $needsSetup?'Set up your account':'Welcome back' ?></h1><p><?= $needsSetup?'Create the first administrator on this computer.':'Sign in to the patient queue system.' ?></p>
<form id="login-form">
<?php if($needsSetup):?><div class="field"><label for="name">Full name</label><input id="name" name="name" required maxlength="100" autocomplete="name"></div><?php endif; ?>
<div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" required autocomplete="username"></div>
<div class="field"><label for="password">Password</label><input id="password" name="password" type="password" required <?= $needsSetup?'minlength="12"':'' ?> autocomplete="<?= $needsSetup?'new-password':'current-password' ?>"></div>
<?php if($needsSetup):?><p class="note">Use at least 12 characters. First account setup only works from localhost.</p><?php endif; ?>
<button type="submit" class="btn full"><?= $needsSetup?'Create administrator':'Sign in' ?></button></form></section>
<script>document.getElementById('login-form').addEventListener('submit',function(e){e.preventDefault();submitAction(this,<?= json_encode($needsSetup?'setup':'login') ?>,r=>location.href=r.redirect||'dashboard.php')})</script>
<?php page_end(); ?>

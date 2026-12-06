<?php
require __DIR__.'/core.php';
if(!current_user()){header('Location: login.php');exit;}
// Direct navigation still asks before ending the session.
page_start('Log out');
?><section class="auth-card"><h1>Log out?</h1><p>Confirm to end your session.</p><div class="inline"><a class="btn light grow" href="dashboard.php">Stay signed in</a><button class="btn grow" onclick="confirmLogout()">Log out</button></div></section>
<?php page_end(); ?>

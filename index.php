<?php
require __DIR__.'/core.php';
header('Location: '.(current_user()?'dashboard.php':'login.php'));
exit;

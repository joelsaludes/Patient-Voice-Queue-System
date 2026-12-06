<?php
declare(strict_types=1);
require __DIR__.'/_bootstrap.php';
api_require_method('POST');
if(!in_array((string)($_POST['action']??''),['export','import'],true))
    api_error('Unsupported backup action.');
// The root implementation checks session, admin role, and CSRF.
require dirname(__DIR__).'/backup_api.php';

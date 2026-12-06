<?php
declare(strict_types=1);
require_once __DIR__.'/database.php';
function hospital_user(): array { return require_login(); }
function hospital_admin(): array { return require_admin(); }
function hospital_check_request(): void { check_csrf(); }
function hospital_is_admin(array $user): bool { return $user['role']==='super_admin'; }

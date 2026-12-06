<?php
declare(strict_types=1);
/** Helpers for these folder endpoints. Root actions load core.php themselves. */
function api_error(string $message,int $status=400): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok'=>false,'message'=>$message]);
    exit;
}
function api_require_method(string $method): void {
    if(($_SERVER['REQUEST_METHOD']??'GET')!==$method)api_error($method.' required.',405);
}
function api_allow_actions(array $allowed): void {
    api_require_method('POST');
    if(!in_array((string)($_POST['action']??''),$allowed,true))api_error('Action is not available in this endpoint.');
    // Root api.php checks session, CSRF, role, and patient state.
    require dirname(__DIR__).'/api.php';
}
function api_get_user(): array {
    api_require_method('GET');
    require_once dirname(__DIR__).'/core.php';
    $user=current_user();
    if(!$user)json_response(['ok'=>false,'message'=>'Please sign in.'],401);
    header('Cache-Control: no-store');
    return $user;
}
function api_is_admin(array $user): bool {return $user['role']==='super_admin';}

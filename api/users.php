<?php
declare(strict_types=1);
require __DIR__.'/_bootstrap.php';
if(($_SERVER['REQUEST_METHOD']??'GET')==='GET'){
    api_get_user();
    if(!api_is_admin(current_user()))json_response(['ok'=>false,'message'=>'Administrator access required.'],403);
    $people=q('SELECT id,full_name,email,role,is_active,created_at,updated_at FROM users ORDER BY full_name')->fetchAll();
    json_response(['ok'=>true,'users'=>$people]);
}
api_allow_actions(['user_add','user_update']);

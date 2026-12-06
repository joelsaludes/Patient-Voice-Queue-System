<?php
declare(strict_types=1);
require __DIR__.'/_bootstrap.php';
api_get_user();
if(!api_is_admin(current_user()))json_response(['ok'=>false,'message'=>'Administrator access required.'],403);
$limit=max(1,min(200,(int)($_GET['limit']??50)));
$offset=max(0,(int)($_GET['offset']??0));
$logs=q('SELECT id,user_id,user_name_snapshot,action_name,description,entity_type,entity_id,created_at FROM activity_logs ORDER BY created_at DESC,id DESC LIMIT '.$limit.' OFFSET '.$offset)->fetchAll();
json_response(['ok'=>true,'activity'=>$logs,'limit'=>$limit,'offset'=>$offset]);

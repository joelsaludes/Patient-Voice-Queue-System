<?php
declare(strict_types=1);
require __DIR__.'/_bootstrap.php';
if(($_SERVER['REQUEST_METHOD']??'GET')==='GET'){
    api_get_user();
    $visitId=filter_input(INPUT_GET,'visit_id',FILTER_VALIDATE_INT);
    if(!$visitId)json_response(['ok'=>false,'message'=>'Provide a valid visit_id.'],400);
    $calls=q('SELECT a.id,a.visit_id,a.visit_office_id,a.identification_mode,a.repeat_count,a.spoken_text,a.announced_at,u.full_name AS announced_by_name FROM announcements a LEFT JOIN users u ON u.id=a.announced_by WHERE a.visit_id=? ORDER BY a.announced_at DESC,a.id DESC',[$visitId])->fetchAll();
    json_response(['ok'=>true,'announcements'=>$calls]);
}
api_allow_actions(['announce']);

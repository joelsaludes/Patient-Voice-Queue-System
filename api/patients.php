<?php
declare(strict_types=1);
if(($_SERVER['REQUEST_METHOD']??'GET')==='GET' && isset($_GET['date'])){require dirname(__DIR__).'/records.php';exit;}
require __DIR__.'/_bootstrap.php';
if(($_SERVER['REQUEST_METHOD']??'GET')==='GET'){
    api_get_user();
    $active=q("SELECT id,queue_number,patient_name,is_yakap,philhealth_number,time_in FROM patient_visits WHERE status='active' ORDER BY queue_number")->fetchAll();
    json_response(['ok'=>true,'patients'=>$active]);
}
api_allow_actions(['patient_add','patient_update','patient_move','patient_finish','office_assign','office_remove']);

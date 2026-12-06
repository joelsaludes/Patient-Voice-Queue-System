<?php
declare(strict_types=1);
require __DIR__.'/_bootstrap.php';
if(($_SERVER['REQUEST_METHOD']??'GET')==='GET'){
    $user=api_get_user();
    $sql='SELECT id,office_name,announcement_script,is_active FROM offices';
    if(!api_is_admin($user))$sql.=' WHERE is_active=1';
    json_response(['ok'=>true,'offices'=>q($sql.' ORDER BY office_name')->fetchAll()]);
}
api_allow_actions(['office_save','office_toggle']);

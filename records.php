<?php
declare(strict_types=1);
require __DIR__.'/core.php';
try {
    require_login();
    $date=(string)($_GET['date']??date('Y-m-d'));
    if(!preg_match('/^\d{4}-\d{2}-\d{2}$/',$date)||!checkdate((int)substr($date,5,2),(int)substr($date,8,2),(int)substr($date,0,4))) throw new RuntimeException('Choose a valid report date.');
    $records=q('SELECT * FROM patient_visits WHERE time_in>=? AND time_in<DATE_ADD(?, INTERVAL 1 DAY) ORDER BY time_in DESC',[$date,$date])->fetchAll();
    foreach($records as &$visit){
        $offices=q('SELECT * FROM visit_offices WHERE visit_id=? ORDER BY id',[$visit['id']])->fetchAll();
        foreach($offices as &$office)$office['announcements']=q('SELECT identification_mode,repeat_count,spoken_text,announced_at,announced_by FROM announcements WHERE visit_office_id=? ORDER BY announced_at',[$office['id']])->fetchAll();
        unset($office);$visit['offices']=$offices;
    }
    unset($visit);
    $days=q('SELECT DATE(time_in) day,COUNT(*) total,SUM(is_yakap) yakap FROM patient_visits GROUP BY DATE(time_in) ORDER BY day DESC LIMIT 366')->fetchAll();
    json_response(['ok'=>true,'records'=>$records,'days'=>$days]);
} catch(Throwable $e){json_response(['ok'=>false,'message'=>$e instanceof RuntimeException?$e->getMessage():'Could not load records.'],400);}

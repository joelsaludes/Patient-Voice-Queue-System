<?php
declare(strict_types=1);
require __DIR__.'/core.php';
$u=require_admin();
if($_SERVER['REQUEST_METHOD']!=='POST') { http_response_code(405); exit('POST required'); }
try{
    check_csrf();
    $tables=['users','settings','offices','patient_visits','visit_offices','announcements','activity_logs','backup_history'];
    $action=(string)($_POST['action']??'');
    if($action==='export'){
        $filename='havilah_queue_'.date('Ymd_His').'.json';
        q('INSERT INTO backup_history(file_name,operation,performed_by,status,details) VALUES(?,?,?,?,?)',[$filename,'export',$u['id'],'success','Full database JSON export']);
        audit($u,'BACKUP_EXPORT',"Exported $filename");
        $contents=[];foreach($tables as $table){
            $columns=array_column(array_filter(q("SHOW COLUMNS FROM `$table`")->fetchAll(),fn($c)=>stripos((string)$c['Extra'],'GENERATED')===false),'Field');
            $list=implode(',',array_map(fn($c)=>'`'.$c.'`',$columns));
            $contents[$table]=q("SELECT $list FROM `$table`")->fetchAll();
        }
        $backup=['format'=>'havilah-queue-backup','version'=>1,'created_at'=>date(DATE_ATOM),'tables'=>$contents];
        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="'.$filename.'"');
        header('X-Content-Type-Options: nosniff');
        echo json_encode($backup,JSON_INVALID_UTF8_SUBSTITUTE|JSON_PRETTY_PRINT);exit;
    }
    if($action==='import'){
        if(!isset($_FILES['backup'])||$_FILES['backup']['error']!==UPLOAD_ERR_OK)throw new RuntimeException('Select a complete backup file. Check upload_max_filesize in php.ini if it is large.');
        if($_FILES['backup']['size']>20*1024*1024)throw new RuntimeException('Backup exceeds the 20 MB upload limit.');
        $backup=json_decode((string)file_get_contents($_FILES['backup']['tmp_name']),true,512,JSON_THROW_ON_ERROR);
        if(!is_array($backup)||($backup['format']??null)!=='havilah-queue-backup'||($backup['version']??null)!==1||!isset($backup['tables'])||array_keys($backup['tables'])!==$tables)throw new RuntimeException('This is not a compatible full database backup.');
        foreach($tables as $table){
            if(!is_array($backup['tables'][$table]))throw new RuntimeException('Backup table is invalid: '.$table);
            $columns=array_column(array_filter(q("SHOW COLUMNS FROM `$table`")->fetchAll(),fn($c)=>stripos((string)$c['Extra'],'GENERATED')===false),'Field');
            foreach($backup['tables'][$table] as $row)if(!is_array($row)||array_diff(array_keys($row),$columns)||array_diff($columns,array_keys($row)))throw new RuntimeException('Backup columns are invalid in '.$table);
        }
        // A separate copy of the current data should be exported before this action.
        $pdo=db();$pdo->exec('SET FOREIGN_KEY_CHECKS=0');$pdo->beginTransaction();
        try{
            foreach(array_reverse($tables) as $table)q("DELETE FROM `$table`");
            foreach($tables as $table){
                foreach($backup['tables'][$table] as $row){
                    $columns=array_keys($row);
                    $quoted=implode(',',array_map(fn($c)=>'`'.$c.'`',$columns));
                    $places=implode(',',array_fill(0,count($columns),'?'));
                    q("INSERT INTO `$table` ($quoted) VALUES ($places)",array_values($row));
                }
            }
            $pdo->commit();
        }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}finally{$pdo->exec('SET FOREIGN_KEY_CHECKS=1');}
        // Record the import after restoring the backup; the old admin may not exist in it.
        q('INSERT INTO backup_history(file_name,operation,performed_by,status,details) VALUES(?,?,?,?,?)',[basename((string)$_FILES['backup']['name']),'import',null,'success','Full database restore']);
        q('INSERT INTO activity_logs(user_id,user_name_snapshot,action_name,description) VALUES(?,?,?,?)',[null,$u['full_name'],'BACKUP_IMPORT','Restored full database backup']);
        // The restored backup replaces users and logs; sign everyone out after restore.
        $_SESSION=[];session_regenerate_id(true);session_destroy();
        json_response(['ok'=>true,'message'=>'Full database restored. Sign in using an account from the backup.','redirect'=>'login.php']);
    }
    throw new RuntimeException('Unknown backup action.');
}catch(Throwable $e){error_log($e->getMessage());json_response(['ok'=>false,'message'=>$e instanceof RuntimeException?$e->getMessage():'Backup operation failed.'],400);}

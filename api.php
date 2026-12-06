<?php
declare(strict_types=1);
require __DIR__.'/core.php';
if ($_SERVER['REQUEST_METHOD']!=='POST') json_response(['ok'=>false,'message'=>'POST required.'],405);
try {
    check_csrf();
    $action=(string)($_POST['action']??'');
    if ($action==='login') {
        if (!empty($_SESSION['login_block_until']) && time()<(int)$_SESSION['login_block_until']) throw new RuntimeException('Too many attempts. Please wait a few minutes.');
        $email=strtolower(trim((string)($_POST['email']??'')));
        $u=q('SELECT * FROM users WHERE email=? AND is_active=1',[$email])->fetch();
        if (!$u || !password_verify((string)($_POST['password']??''),$u['password_hash'])) {
            $_SESSION['login_failures']=($_SESSION['login_failures']??0)+1;
            if ($_SESSION['login_failures']>=5) { $_SESSION['login_block_until']=time()+300; $_SESSION['login_failures']=0; }
            throw new RuntimeException('Invalid email or password.');
        }
        session_regenerate_id(true); $_SESSION['user_id']=(int)$u['id']; unset($_SESSION['login_failures'],$_SESSION['login_block_until']);
        audit($u,'LOGIN','Signed in'); json_response(['ok'=>true,'message'=>'Welcome back.','redirect'=>'dashboard.php']);
    }
    if ($action==='setup') {
        if ((int)q('SELECT COUNT(*) FROM users')->fetchColumn()!==0) throw new RuntimeException('The administrator already exists.');
        if (!in_array($_SERVER['REMOTE_ADDR']??'', ['127.0.0.1','::1'], true)) throw new RuntimeException('First setup is allowed only on this computer.');
        $name=trim((string)($_POST['name']??''));$email=strtolower(trim((string)($_POST['email']??'')));$pass=(string)($_POST['password']??'');
        if (mb_strlen($name)<2||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pass)<12) throw new RuntimeException('Enter a name, valid email, and password of at least 12 characters.');
        q('INSERT INTO users(full_name,email,password_hash,role) VALUES(?,?,?,?)',[$name,$email,password_hash($pass,PASSWORD_DEFAULT),'super_admin']);
        $id=(int)db()->lastInsertId(); session_regenerate_id(true);$_SESSION['user_id']=$id;
        audit(['id'=>$id,'full_name'=>$name],'SETUP','Created first administrator');json_response(['ok'=>true,'message'=>'Administrator created.','redirect'=>'dashboard.php']);
    }
    $u=current_user(); if(!$u) json_response(['ok'=>false,'message'=>'Session ended. Please sign in again.'],401);
    $admin=$u['role']==='super_admin';
    $id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT) ?: 0;
    $visit=$id ? q('SELECT * FROM patient_visits WHERE id=?',[$id])->fetch() : false;
    $active=function() use ($visit): void { if (!$visit || $visit['status']!=='active') throw new RuntimeException('Only active visits can be changed.'); };
    $actor=(int)$u['id'];
    switch ($action) {
        case 'logout': audit($u,'LOGOUT','Signed out');$_SESSION=[];session_regenerate_id(true);session_destroy();json_response(['ok'=>true,'redirect'=>'login.php']);
        case 'state':
            $slots=(int)q('SELECT queue_slots FROM settings WHERE id=1')->fetchColumn();
            $today=q('SELECT * FROM patient_visits WHERE time_in>=CURDATE() AND time_in<CURDATE()+INTERVAL 1 DAY ORDER BY time_in DESC')->fetchAll();
            $activeVisits=q("SELECT * FROM patient_visits WHERE status='active' ORDER BY queue_number")->fetchAll();
            $offices=q('SELECT id,office_name,announcement_script,is_active FROM offices ORDER BY is_active DESC,office_name')->fetchAll();
            $assigned=q('SELECT v.*,p.patient_name,p.queue_number,p.status FROM visit_offices v JOIN patient_visits p ON p.id=v.visit_id WHERE p.status=\'active\' ORDER BY v.id')->fetchAll();
            json_response(['ok'=>true,'slots'=>$slots,'today'=>$today,'active'=>$activeVisits,'offices'=>$offices,'assigned'=>$assigned,'day'=>date('Y-m-d')]);
        case 'patient_add':
            $slot=(int)($_POST['slot']??0);$limit=(int)q('SELECT queue_slots FROM settings WHERE id=1')->fetchColumn();
            if ($slot<1||$slot>$limit) throw new RuntimeException('Select a valid queue slot.');
            $name=trim((string)($_POST['name']??''));if ($name===''||mb_strlen($name)>150) throw new RuntimeException('Enter a patient name under 150 characters.');
            $yakap=isset($_POST['yakap']) && $_POST['yakap']==='1' ? 1:0;
            $numbers=trim((string)($_POST['member_number']??''));
            $officeIds=array_unique(array_filter(array_map('intval',(array)($_POST['offices']??[]))));
            db()->beginTransaction();
            q('INSERT INTO patient_visits(queue_number,patient_name,is_yakap,philhealth_number,created_by) VALUES(?,?,?,?,?)',[$slot,$name,$yakap,$yakap?mb_substr($numbers,0,50):null,$actor]);
            $visitId=(int)db()->lastInsertId();
            foreach ($officeIds as $officeId) {
                $o=q('SELECT * FROM offices WHERE id=? AND is_active=1',[$officeId])->fetch();if (!$o) throw new RuntimeException('One of the selected offices is unavailable.');
                q('INSERT INTO visit_offices(visit_id,office_id,office_name_snapshot,script_snapshot) VALUES(?,?,?,?)',[$visitId,$officeId,$o['office_name'],$o['announcement_script']]);
            }
            audit($u,'PATIENT_ADD',"Registered $name in slot $slot",'patient_visit',$visitId);db()->commit();json_response(['ok'=>true,'message'=>'Patient registered.']);
        case 'patient_update':
            $active();$name=trim((string)($_POST['name']??''));if ($name===''||mb_strlen($name)>150) throw new RuntimeException('Enter a valid patient name.');
            $yakap=($_POST['yakap']??'0')==='1'?1:0;
            q('UPDATE patient_visits SET patient_name=?,is_yakap=?,philhealth_number=? WHERE id=? AND status=\'active\'',[$name,$yakap,$yakap?mb_substr(trim((string)($_POST['member_number']??'')),0,50):null,$id]);
            audit($u,'PATIENT_UPDATE',"Updated active visit #$id",'patient_visit',$id);json_response(['ok'=>true,'message'=>'Patient updated.']);
        case 'patient_move':
            $active();$slot=(int)($_POST['slot']??0);$limit=(int)q('SELECT queue_slots FROM settings WHERE id=1')->fetchColumn();
            if ($slot<1||$slot>$limit) throw new RuntimeException('Select a valid slot.');
            q("UPDATE patient_visits SET queue_number=? WHERE id=? AND status='active'",[$slot,$id]);
            audit($u,'PATIENT_MOVE',"Moved visit #$id from slot {$visit['queue_number']} to $slot",'patient_visit',$id);json_response(['ok'=>true,'message'=>'Patient moved.']);
        case 'patient_finish':
            $active();q("UPDATE patient_visits SET status='completed',time_out=NOW() WHERE id=? AND status='active'",[$id]);
            audit($u,'PATIENT_FINISH',"Completed visit #$id, releasing slot {$visit['queue_number']}",'patient_visit',$id);json_response(['ok'=>true,'message'=>'Transaction completed. Slot is available.']);
        case 'office_assign':
            $active();$officeId=(int)($_POST['office_id']??0);
            $o=q('SELECT * FROM offices WHERE id=? AND is_active=1',[$officeId])->fetch();if (!$o) throw new RuntimeException('Select an active office.');
            if (q('SELECT id FROM visit_offices WHERE visit_id=? AND office_id=?',[$id,$officeId])->fetch()) throw new RuntimeException('Office is already assigned.');
            q('INSERT INTO visit_offices(visit_id,office_id,office_name_snapshot,script_snapshot) VALUES(?,?,?,?)',[$id,$officeId,$o['office_name'],$o['announcement_script']]);
            audit($u,'OFFICE_ASSIGN',"Assigned {$o['office_name']} to visit #$id",'patient_visit',$id);json_response(['ok'=>true,'message'=>'Office assigned.']);
        case 'office_remove':
            $active();$assignedId=(int)($_POST['assigned_id']??0);
            $o=q('SELECT * FROM visit_offices WHERE id=? AND visit_id=?',[$assignedId,$id])->fetch();if (!$o) throw new RuntimeException('Assigned office not found.');
            if (q('SELECT id FROM announcements WHERE visit_office_id=? LIMIT 1',[$assignedId])->fetch()) throw new RuntimeException('An announced office cannot be removed.');
            q('DELETE FROM visit_offices WHERE id=?',[$assignedId]);audit($u,'OFFICE_REMOVE',"Removed {$o['office_name_snapshot']} from visit #$id",'patient_visit',$id);json_response(['ok'=>true,'message'=>'Office removed.']);
        case 'announce':
            $active();$assignedId=(int)($_POST['assigned_id']??0);$mode=(string)($_POST['mode']??'number');$repeat=(int)($_POST['repeat_count']??2);
            if (!in_array($mode,['name','number','both'],true)||$repeat<1||$repeat>10) throw new RuntimeException('Choose name, number, or both and 1 to 10 repeats.');
            $o=q('SELECT * FROM visit_offices WHERE id=? AND visit_id=?',[$assignedId,$id])->fetch();if (!$o) throw new RuntimeException('Office not assigned to this patient.');
            $subject=$mode==='name'?$visit['patient_name']:($mode==='number'?'number '.$visit['queue_number']:'number '.$visit['queue_number'].', '.$visit['patient_name']);
            $script=rtrim(trim($o['script_snapshot']),'.! ');
            $speech='Patient '.$subject.', '.$script.'.';
            q('INSERT INTO announcements(visit_id,visit_office_id,identification_mode,repeat_count,spoken_text,announced_by) VALUES(?,?,?,?,?,?)',[$id,$assignedId,$mode,$repeat,$speech,$actor]);
            audit($u,'ANNOUNCE',"Called visit #$id to {$o['office_name_snapshot']} by $mode, $repeat time(s)",'patient_visit',$id);
            json_response(['ok'=>true,'message'=>'Announcement saved.','speech'=>$speech,'repeat_count'=>$repeat]);
        case 'slots_save':
            if (!$admin) throw new RuntimeException('Administrator access required.');$count=(int)($_POST['count']??0);
            if ($count<1||$count>500) throw new RuntimeException('Choose 1 to 500 queue slots.');
            $highest=(int)q("SELECT COALESCE(MAX(queue_number),0) FROM patient_visits WHERE status='active'")->fetchColumn();
            if ($count<$highest) throw new RuntimeException('Move or finish occupied slots above the new limit.');
            q('UPDATE settings SET queue_slots=?,updated_by=? WHERE id=1',[$count,$actor]);audit($u,'SLOTS_SAVE',"Changed queue slots to $count");json_response(['ok'=>true,'message'=>'Queue slots updated.']);
        case 'office_save':
            if (!$admin) throw new RuntimeException('Administrator access required.');
            $name=trim((string)($_POST['name']??''));$script=trim((string)($_POST['script']??''));
            if ($name===''||$script===''||mb_strlen($name)>100||mb_strlen($script)>255) throw new RuntimeException('Enter an office name and script.');
            if ($id) {q('UPDATE offices SET office_name=?,announcement_script=?,updated_at=NOW() WHERE id=?',[$name,$script,$id]);$oid=$id;}
            else {q('INSERT INTO offices(office_name,announcement_script,created_by) VALUES(?,?,?)',[$name,$script,$actor]);$oid=(int)db()->lastInsertId();}
            audit($u,'OFFICE_SAVE',"Saved office $name",'office',$oid);json_response(['ok'=>true,'message'=>'Office saved.']);
        case 'office_toggle':
            if (!$admin) throw new RuntimeException('Administrator access required.');$o=q('SELECT * FROM offices WHERE id=?',[$id])->fetch();if (!$o) throw new RuntimeException('Office not found.');
            q('UPDATE offices SET is_active=1-is_active,updated_at=NOW() WHERE id=?',[$id]);audit($u,'OFFICE_TOGGLE',"Changed office {$o['office_name']}",'office',$id);json_response(['ok'=>true,'message'=>'Office availability updated.']);
        case 'profile_save':
            $name=trim((string)($_POST['name']??''));if (mb_strlen($name)<2||mb_strlen($name)>100) throw new RuntimeException('Enter a valid name.');
            q('UPDATE users SET full_name=?,updated_at=NOW() WHERE id=?',[$name,$actor]);audit($u,'PROFILE_SAVE','Updated own profile');json_response(['ok'=>true,'message'=>'Profile updated.']);
        case 'password_save':
            if (!password_verify((string)($_POST['current_password']??''),q('SELECT password_hash FROM users WHERE id=?',[$actor])->fetchColumn())) throw new RuntimeException('Current password is incorrect.');
            $pass=(string)($_POST['password']??'');if(strlen($pass)<12) throw new RuntimeException('New password needs at least 12 characters.');
            q('UPDATE users SET password_hash=?,updated_at=NOW() WHERE id=?',[password_hash($pass,PASSWORD_DEFAULT),$actor]);audit($u,'PASSWORD_SAVE','Changed own password');json_response(['ok'=>true,'message'=>'Password updated.']);
        case 'user_add':
            if (!$admin) throw new RuntimeException('Administrator access required.');$name=trim((string)($_POST['name']??''));$email=strtolower(trim((string)($_POST['email']??'')));$pass=(string)($_POST['password']??'');$role=(string)($_POST['role']??'staff');
            if (mb_strlen($name)<2||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pass)<12||!in_array($role,['staff','super_admin'],true)) throw new RuntimeException('Enter a name, valid email, valid role, and password of at least 12 characters.');
            q('INSERT INTO users(full_name,email,password_hash,role) VALUES(?,?,?,?)',[$name,$email,password_hash($pass,PASSWORD_DEFAULT),$role]);
            $newId=(int)db()->lastInsertId();audit($u,'USER_ADD',"Added staff user $email",'user',$newId);json_response(['ok'=>true,'message'=>'Staff user created.']);
        case 'user_update':
            if (!$admin) throw new RuntimeException('Administrator access required.');$target=q('SELECT * FROM users WHERE id=?',[$id])->fetch();if (!$target) throw new RuntimeException('User not found.');
            $role=(string)($_POST['role']??'staff');$enabled=($_POST['enabled']??'0')==='1'?1:0;if(!in_array($role,['staff','super_admin'],true)) throw new RuntimeException('Invalid role.');
            if ($id===$actor && ($role!=='super_admin'||!$enabled)) throw new RuntimeException('You cannot remove your own administrator access.');
            q('UPDATE users SET role=?,is_active=?,updated_at=NOW() WHERE id=?',[$role,$enabled,$id]);audit($u,'USER_UPDATE',"Updated access for {$target['email']}",'user',$id);json_response(['ok'=>true,'message'=>'User access updated.']);
        default: throw new RuntimeException('Unknown action.');
    }
} catch (PDOException $ex) {
    try { if (db()->inTransaction()) db()->rollBack(); } catch (Throwable $ignored) {}
    error_log($ex->getMessage());
    $msg=$ex->getCode()==='23000'?'This slot, email, or record is already in use.':'A database error occurred. Check the setup and try again.';
    json_response(['ok'=>false,'message'=>$msg],400);
} catch (Throwable $ex) {
    try { if (db()->inTransaction()) db()->rollBack(); } catch (Throwable $ignored) {}
    json_response(['ok'=>false,'message'=>$ex instanceof RuntimeException?$ex->getMessage():'The action could not be completed.'],400);
}

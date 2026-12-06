<?php
declare(strict_types=1);
// Set these values to match your XAMPP MySQL configuration.
const DB_HOST = '127.0.0.1';
const DB_PORT = 3306;
const DB_NAME = 'havila_queue';
const DB_USER = 'root';
const DB_PASSWORD = '';
date_default_timezone_set('Asia/Manila');
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['httponly' => true, 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'samesite' => 'Lax']);
    session_start();
}
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO('mysql:host='.DB_HOST.';port='.DB_PORT.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASSWORD,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]);
        $pdo->exec("SET time_zone = '+08:00'");
    }
    return $pdo;
}
function q(string $sql, array $params = []): PDOStatement { $s = db()->prepare($sql); $s->execute($params); return $s; }
function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function csrf(): string { if (!isset($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function check_csrf(): void { if (!hash_equals(csrf(), (string)($_POST['csrf'] ?? ''))) throw new RuntimeException('Your session expired. Reload and try again.'); }
function current_user(): ?array {
    if (empty($_SESSION['user_id'])) return null;
    $u = q('SELECT id,full_name,email,role,is_active FROM users WHERE id=?', [(int)$_SESSION['user_id']])->fetch();
    return $u && (int)$u['is_active'] === 1 ? $u : null;
}
function require_login(): array { $u=current_user(); if (!$u) { header('Location: login.php'); exit; } return $u; }
function require_admin(): array { $u=require_login(); if ($u['role'] !== 'super_admin') { http_response_code(403); exit('Administrator access required.'); } return $u; }
function audit(array $user, string $action, string $detail, ?string $entity=null, ?int $entityId=null): void {
    q('INSERT INTO activity_logs(user_id,user_name_snapshot,action_name,description,entity_type,entity_id) VALUES(?,?,?,?,?,?)',
      [$user['id'],$user['full_name'],$action,$detail,$entity,$entityId]);
}
function json_response(array $data, int $status=200): never { http_response_code($status); header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store'); echo json_encode($data, JSON_INVALID_UTF8_SUBSTITUTE); exit; }
function page_start(string $title, string $active='', ?array $user=null): void {
    $first=$user ? strtoupper(mb_substr($user['full_name'],0,1)) : 'H';
    $cssPath = file_exists(__DIR__.'/assets/css/style.css') ? 'assets/css/style.css' : (file_exists(__DIR__.'/style.css') ? 'style.css' : 'assets/assets/css/style.css');
    $logoPath = file_exists(__DIR__.'/assets/images/logo.png') ? 'assets/images/logo.png' : (file_exists(__DIR__.'/logo.png') ? 'logo.png' : 'assets/assets/images/logo.png');
    $scriptPath = file_exists(__DIR__.'/assets/js/app.js') ? __DIR__.'/assets/js/app.js' : (file_exists(__DIR__.'/app.js') ? __DIR__.'/app.js' : __DIR__.'/assets/assets/js/app.js');
    ?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="<?= e(csrf()) ?>"><title><?= e($title) ?> · Havilah Polymedic</title><script defer src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script><link rel="stylesheet" href="<?= e($cssPath) ?>"><script><?php if (is_file($scriptPath)) readfile($scriptPath); ?></script></head><body>
    <?php if ($user): ?><div class="layout"><aside class="sidebar" id="sidebar"><div class="brand"><img src="<?= e($logoPath) ?>" alt="Havilah Polymedic" onerror="this.style.display='none';this.nextElementSibling.style.display='grid'"><span class="brand-fallback" style="display:none">H</span><div><strong>HAVILAH</strong><small>POLYMEDIC</small></div></div><div class="nav-caption">WORKSPACE</div><nav>
    <?php foreach (['dashboard.php'=>['Dashboard','▦'],'offices.php'=>['Offices to visit','⌂'],'patients.php'=>['Patients today','☷'],'reports.php'=>['Reports','▤'],'backup_recovery.php'=>['Backup & recovery','⟳'],'profile.php'=>['My profile','◉']] as $file=>$item): if($file==='backup_recovery.php' && $user['role']!=='super_admin') continue; ?>
    <a class="nav-link <?= $active===$file?'active':'' ?>" href="<?= $file ?>"><span class="nav-symbol"><?= $item[1] ?></span><?= e($item[0]) ?></a><?php endforeach; ?>
    <?php if ($user['role']==='super_admin'): ?><div class="nav-caption sub">ADMINISTRATION</div><a class="nav-link <?= $active==='users.php'?'active':'' ?>" href="users.php"><span class="nav-symbol">♙</span>Staff users</a><a class="nav-link <?= $active==='activity_log.php'?'active':'' ?>" href="activity_log.php"><span class="nav-symbol">◷</span>Activity log</a><?php endif; ?></nav><div class="side-bottom">Patient queue system<small>Asia/Manila time</small></div></aside>
    <div class="main"><header class="topbar"><button class="menu-button" type="button" onclick="document.getElementById('sidebar').classList.toggle('open')" aria-label="Open menu">☰</button><span class="top-title"><?= e($title) ?></span><div class="top-right"><span class="today-date"><?= date('M d, Y') ?></span><span class="avatar"><?= e($first) ?></span><span class="who"><b><?= e($user['full_name']) ?></b><small><?= $user['role']==='super_admin'?'Super admin':'Staff' ?></small></span><button class="logout" type="button" onclick="confirmLogout()">Log out</button></div></header><main class="content">
    <?php else: ?><main class="auth-screen"><?php endif; ?>
<?php }
function page_end(?array $user=null): void { echo $user ? '</main></div></div>' : '</main>'; echo '</body></html>'; }

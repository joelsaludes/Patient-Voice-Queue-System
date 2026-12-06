<?php
declare(strict_types=1);
/**
 * Navigation definition for future modular pages. The existing site renders
 * this same menu through page_start() in ../core.php, so this file avoids
 * printing a second sidebar if included by an existing page.
 */
function hospital_navigation(string $role): array {
    $links=[
        'dashboard.php'=>'Dashboard',
        'offices.php'=>'Offices to visit',
        'patients.php'=>'Patients today',
        'reports.php'=>'Reports',
        'profile.php'=>'My profile',
    ];
    if($role==='super_admin'){
        $links['backup_recovery.php']='Backup & recovery';
        $links['users.php']='Staff users';
        $links['activity_log.php']='Activity log';
    }
    return $links;
}

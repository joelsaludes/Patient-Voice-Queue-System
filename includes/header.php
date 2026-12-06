<?php
declare(strict_types=1);
/**
 * Optional shared header for new pages.
 * The existing root pages already call page_start() from core.php.
 * Set $pageTitle and $activePage before including this file.
 */
require_once dirname(__DIR__).'/config/auth.php';
$user=hospital_user();
$pageTitle=$pageTitle??'Dashboard';
$activePage=$activePage??'dashboard.php';
page_start((string)$pageTitle,(string)$activePage,$user);

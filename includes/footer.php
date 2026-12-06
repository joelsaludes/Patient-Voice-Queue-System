<?php
declare(strict_types=1);
/** Close a page opened by includes/header.php. */
require_once dirname(__DIR__).'/core.php';
page_end($user??current_user());

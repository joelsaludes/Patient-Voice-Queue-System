<?php
declare(strict_types=1);
/**
 * Uses the same PDO connection as the working root files.
 * Update MySQL host, port, username, and password once in ../core.php.
 * Then both the root pages and these folder endpoints use the same database.
 */
require_once dirname(__DIR__).'/core.php';
function hospital_database(): PDO { return db(); }
function hospital_query(string $sql, array $parameters=[]): PDOStatement { return q($sql,$parameters); }

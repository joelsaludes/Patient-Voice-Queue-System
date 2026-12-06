Database name: havila_queue

Run havila_queue.sql in phpMyAdmin's SQL tab. It creates the complete schema
and starts with nine queue slots. It does not add a sample administrator or
a default password. Visit login.php from localhost to create the first account.

The root ZIP also contains schema.sql with the same SQL. Import one copy only.
The root backup_recovery.php exports and restores complete JSON database
backups. Its backup files are not SQL scripts for phpMyAdmin.

HAVILAH POLYMEDIC QUEUE — COMPLETE PROJECT

Extract all files and folders directly into C:\xampp\htdocs\Havilah Queue\.
You should see index.php, core.php, api.php, config, includes, api,
database, and assets at the SAME level.
Inside assets you should see css, js, and images.

If you extracted an earlier asset ZIP into assets, an unused
assets\assets folder may remain. Once the complete project is copied,
you may remove that extra nested folder.

The pages load assets/css/style.css, assets/js/app.js, and
assets/images/logo.png directly. The other asset scripts are kept as
organized source for later updates; dashboard and reports currently
contain their working page scripts inline.

Database: havila_queue. For a new installation, run
database/havila_queue.sql in phpMyAdmin, then create the first admin
at http://localhost/Havilah%20Queue/login.php.
If you already have patient records, DO NOT delete or re-create the
database. Replacing project files does not erase MySQL records.
Check DB_PORT and DB_PASSWORD at the top of core.php if needed.

The browser must reach the SweetAlert2 CDN for popups.
Use XAMPP PHP 8.1+ with PDO MySQL and mbstring.

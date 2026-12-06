HAVILAH POLYMEDIC | ASSET FOLDER

assets/css/style.css       Full red/cyan site stylesheet.
assets/js/app.js           Shared AJAX, SweetAlert, modal, and logout helpers.
assets/js/dashboard.js     Queue grid, patient modal, office actions, and announcement choices.
assets/js/announcements.js Reusable browser voice playback, default two repeats.
assets/js/reports.js       Calendar/date report loading and filtering.
assets/images/logo.png     The Havilah Polymedic logo image supplied in the conversation.

COMPATIBILITY WITH THE EARLIER MAIN-FOLDER ZIP
The PHP pages from the first ZIP already use the working style.css and app.js
in the main folder. They also contain their dashboard and reports scripts inline.
This assets ZIP does not overwrite those pages or change how they run.

To display the logo with the existing PHP pages, copy
assets/images/logo.png to the main havila_queue folder as logo.png.

For a future modular version, update core.php to link assets/css/style.css
and assets/js/app.js, and move the inline page scripts to the matching files.
Dashboard's separate script reads window.HAVILAH_STAFF_ONLY, which the PHP page
must set to true for staff and false for super admins before loading it.
The backend always checks access regardless of this setting.

SweetAlert2 and DM Sans currently load from the internet in core.php.
Do not link both the inline dashboard script and assets/js/dashboard.js on the
same page, because the queue actions would run twice.

<?php
// Local development settings. Change these values to match your XAMPP/MySQL setup.
define('APP_NAME', 'Campus Event Registration System');
define('BASE_URL', '/Campus_Event_Registration_System'); // Change if your folder name is different.
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'campus_event_db');
define('DB_USER', 'root');
define('DB_PASS', ''); // XAMPP default is usually blank. Set your MySQL password if you have one.

// Brevo transactional email API. Add your own API key and verified sender details.
// If left blank, the system still works and records that email is not configured.
define('BREVO_API_KEY', '');
define('MAIL_FROM', 'your-verified-sender@example.com');
define('MAIL_FROM_NAME', APP_NAME);

date_default_timezone_set('Africa/Accra');

<?php
// Database settings (reads Railway variables, falls back to local)
define('DB_HOST', getenv('MYSQLHOST') ?: '127.0.0.1');
define('DB_PORT', getenv('MYSQLPORT') ?: '3306');
define('DB_NAME', getenv('MYSQLDATABASE') ?: 'samfix');
define('DB_USER', getenv('MYSQLUSER') ?: 'root');
define('DB_PASS', getenv('MYSQLPASSWORD') ?: 'abregana');   // local password only

// App settings
const APP_NAME = 'SamFix';
const BASE_URL = '';  // must match how you open the site

const STATUSES = ['Pending', 'In Progress', 'Ready for pickup', 'Completed', 'Cancelled'];

// Shop details shown on the home page (edit these to your real shop info)
const SHOP_NAME       = 'SamFix Service Center';
const SHOP_ADDRESS    = 'Poblacion, Claveria, Misamis Oriental, Philippines';
const SHOP_AREA       = 'Poblacion, Claveria, Misamis Oriental, Philippines'; 
const SHOP_HOURS      = ['Monday to Friday · 9 AM to 6 PM', 'Saturday · 10 AM to 4 PM'];
const SHOP_PHONE      = '09682215995';
const SHOP_EMAIL      = 'samfix@gmail.com';
const SHOP_TURNAROUND = '2–3 business days';

// Error handling (task 5.2)
const APP_DEBUG = true;   // true while developing; set to false when you deploy
const LOG_FILE  = __DIR__ . '/../logs/error-log.php';

require_once __DIR__ . '/errors.php'; 
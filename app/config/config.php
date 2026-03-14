<?php
// DB Params
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'cleanmvc');

// App Root
define('APPROOT', dirname(dirname(__FILE__)));

// URL Root  — change port if needed
define('URLROOT', 'http://localhost:5050/surgeiq');

// Site Name
define('SITENAME', 'SurgeIQ');

// Session config
define('SESSION_LIFETIME',  1800);   // 30 min idle timeout
define('MAX_LOGIN_ATTEMPTS', 5);     // lockout after N fails
define('LOCKOUT_MINUTES',   15);     // lockout duration

// CSRF token name
define('CSRF_TOKEN_NAME', '_csrf_token');

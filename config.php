<?php
// Configuration MySQL (edit this file in your environment)
// You can also override values using environment variables.

define('SITE_NAME', getenv('SITE_NAME') ?: '');

define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'banane_akono');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');

// Security
define('CSRF_SESSION_KEY', 'banane_akono_csrf_token');


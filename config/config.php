<?php
// config/config.php
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'blog_rbac_db');
define('DB_PORT', getenv('DB_PORT') ?: 3306);

define('JWT_SECRET', getenv('JWT_SECRET') ?: 'replace_this_with_a_long_random_secret');
define('JWT_ALGO', 'HS256');
define('JWT_EXP_SECONDS', 3600); // 1 hour
define('APP_DEBUG', true);

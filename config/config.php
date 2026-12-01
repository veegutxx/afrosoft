<?php
/**
 * Afrosoft Holdings — Core Application & Database Configuration
 */

define('APP_NAME', 'Afrosoft Holdings');
define('APP_ENV', getenv('APP_ENV') ?: 'production');
define('APP_BASE_PATH', rtrim(getenv('APP_BASE_PATH') ?: '', '/'));

// MySQL / MariaDB Configuration (override via environment variables in production)
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'afrosoft_cms');
define('DB_USER', getenv('DB_USER') ?: 'afrosoft_user');
define('DB_PASS', getenv('DB_PASS') ?: 'AfroSoft#2026!');

// Upload directory
define('UPLOAD_DIR', dirname(__DIR__) . '/assets/uploads');
define('UPLOAD_URL', APP_BASE_PATH . '/assets/uploads');

// Session settings
define('SESSION_NAME', 'afrosoft_cms_sid');

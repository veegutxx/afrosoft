<?php
/**
 * Afrosoft Holdings — Core Application & Database Configuration
 * Auto-detects subdirectory deployments (e.g. http://127.0.0.1/afrosoft/ on MAMP/XAMPP)
 * as well as root deployments (e.g. https://afrosoft.co.zw/ or php -S).
 */

define('APP_NAME', 'Afrosoft Holdings');
define('APP_ENV', getenv('APP_ENV') ?: 'production');

// Auto-detect APP_BASE_PATH when deployed inside a subfolder (such as MAMP htdocs/afrosoft)
$envBasePath = getenv('APP_BASE_PATH');
if ($envBasePath !== false) {
    $detectedBasePath = rtrim($envBasePath, '/');
} else {
    $projectRoot = str_replace('\\', '/', realpath(dirname(__DIR__)) ?: dirname(__DIR__));
    $docRootRaw  = $_SERVER['DOCUMENT_ROOT'] ?? '';
    $docRoot     = $docRootRaw !== '' ? str_replace('\\', '/', realpath($docRootRaw) ?: $docRootRaw) : '';
    $docRoot     = rtrim($docRoot, '/');

    if ($docRoot !== '' && str_starts_with($projectRoot, $docRoot)) {
        $detectedBasePath = rtrim(substr($projectRoot, strlen($docRoot)), '/');
    } else {
        $detectedBasePath = '';
    }
}
define('APP_BASE_PATH', $detectedBasePath);

// MySQL / MariaDB Configuration (override via environment variables or edit directly for MAMP)
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306'); // On default MAMP macOS, MySQL port is often 8889 (or 3306 if configured)
define('DB_NAME', getenv('DB_NAME') ?: 'inungutech_afrosoft'); // On default MAMP, database name is 'afrosoft'
define('DB_USER', getenv('DB_USER') ?: 'inungutech_afrosoft'); // On default MAMP, user is 'root'
define('DB_PASS', getenv('DB_PASS') ?: 'AfroSoft#2026!'); // On default MAMP, password is 'root'

// Upload directory
define('UPLOAD_DIR', dirname(__DIR__) . '/assets/uploads');
define('UPLOAD_URL', APP_BASE_PATH . '/assets/uploads');

// Session settings
define('SESSION_NAME', 'afrosoft_cms_sid');

<?php
/**
 * Afrosoft Holdings — Unified Bootstrap
 */

if (session_status() === PHP_SESSION_NONE) {
    session_name('afrosoft_cms_sid');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once dirname(__DIR__) . '/config/database.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/auth.php';

$pdo = Database::getConnection();
$siteSettings = load_settings($pdo);
$csrfToken = csrf_token();

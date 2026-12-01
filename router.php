<?php
/**
 * Router for PHP built-in development server (php -S)
 * Enforces clean folder-based routing (/about/, /careers/, /admin/, etc.)
 */
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$docRoot = __DIR__;

// Block access to internal directories
if (preg_match('#^/(config|database|includes|src|node_modules)(/|$)#', $uri)) {
    http_response_code(403);
    echo '403 Forbidden';
    exit;
}

$fullPath = $docRoot . $uri;

// Serve existing static files directly
if ($uri !== '/' && is_file($fullPath)) {
    // Allow direct execution of API PHP endpoints
    if (str_ends_with($fullPath, '.php')) {
        require $fullPath;
        return true;
    }
    return false;
}

// Folder-based routing: redirect /folder to /folder/
if ($uri !== '/' && !str_ends_with($uri, '/') && is_dir($fullPath)) {
    $query = $_SERVER['QUERY_STRING'] ? '?' . $_SERVER['QUERY_STRING'] : '';
    header('Location: ' . $uri . '/' . $query, true, 301);
    exit;
}

// Serve folder/index.php
$folderIndex = rtrim($fullPath, '/') . '/index.php';
if (is_file($folderIndex)) {
    $_SERVER['SCRIPT_NAME'] = rtrim($uri, '/') . '/index.php';
    chdir(dirname($folderIndex));
    require $folderIndex;
    return true;
}

// 404 fallback
http_response_code(404);
require $docRoot . '/404/index.php';
return true;

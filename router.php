<?php
$requestUri = $_SERVER['REQUEST_URI'];
$path = parse_url($requestUri, PHP_URL_PATH);
$fullPath = $_SERVER['DOCUMENT_ROOT'] . $path;

// Serve existing files (css/js/images/etc.) directly
if ($path !== '/' && is_file(__DIR__ . $path)) {
  return false;
}

// Emulate the .htaccess rewrite for *.html
if (preg_match('#^/([^/]+)\.html$#', $path, $matches)) {
  $_GET['page'] = $matches[1];
  require __DIR__ . '/index.php';
  return true;
}

// Default: load index.php (handles ?page=… or homepage)
require __DIR__ . '/index.php';

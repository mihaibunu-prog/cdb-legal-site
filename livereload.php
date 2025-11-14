<?php
declare(strict_types=1);

// Tiny polling endpoint for live reload during local development.
// The PHP built-in server is single-threaded, so we keep requests short.

header('Content-Type: application/json');
header('Cache-Control: no-cache, must-revalidate');

$root = __DIR__;
$watchedPaths = [
    $root . '/css',
    $root . '/js',
    $root . '/images',
    $root . '/Noutati-stiri',
    $root . '/news',
    $root . '/photos',
    $root . '/revolution',
    $root . '/fonts',
    $root, // top-level PHP/HTML files
];

$allowedExtensions = [
    'php',
    'html',
    'htm',
    'css',
    'js',
    'json',
    'xml',
    'svg',
    'png',
    'jpg',
    'jpeg',
    'gif',
    'webp',
];

/**
 * Return the most recent modification time across all watched files.
 */
function latestMTime(array $paths, array $extensions): int
{
    $latest = 0;
    $flags = \FilesystemIterator::SKIP_DOTS;

    foreach ($paths as $path) {
        if (is_dir($path)) {
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($path, $flags)
            );

            /** @var \SplFileInfo $file */
            foreach ($iterator as $file) {
                if (!$file->isFile()) {
                    continue;
                }
                $ext = strtolower($file->getExtension());
                if (!in_array($ext, $extensions, true)) {
                    continue;
                }
                $mtime = $file->getMTime();
                if ($mtime > $latest) {
                    $latest = $mtime;
                }
            }
        } elseif (is_file($path)) {
            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            if (!in_array($ext, $extensions, true)) {
                continue;
            }
            $mtime = filemtime($path);
            if ($mtime > $latest) {
                $latest = $mtime;
            }
        }
    }

    return $latest;
}

clearstatcache();
$timestamp = latestMTime($watchedPaths, $allowedExtensions);

echo json_encode([
    'timestamp' => $timestamp,
]);

<?php

/**
 * Vercel Serverless Function entry point for Laravel.
 * Vercel runtime filesystem is read-only except /tmp.
 */

// Set up /tmp directories for Laravel
$tmpStorage = '/tmp/storage';

$dirs = [
    $tmpStorage . '/framework/views',
    $tmpStorage . '/framework/cache/data',
    $tmpStorage . '/framework/sessions',
    $tmpStorage . '/app/public',
    $tmpStorage . '/logs',
    '/tmp/bootstrap/cache',
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// Set environment variables before Laravel boots
$_ENV['APP_STORAGE'] = $tmpStorage;
$_SERVER['APP_STORAGE'] = $tmpStorage;
putenv("APP_STORAGE={$tmpStorage}");

// Copy uploaded files from bundled storage to /tmp if needed
$sourceStorage = __DIR__ . '/../storage/app/public';
$destStorage = $tmpStorage . '/app/public';
if (is_dir($sourceStorage)) {
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($sourceStorage, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    foreach ($iterator as $item) {
        $destPath = $destStorage . '/' . $iterator->getSubPathname();
        if ($item->isDir()) {
            if (!is_dir($destPath)) {
                mkdir($destPath, 0755, true);
            }
        } elseif (!file_exists($destPath)) {
            @copy($item->getPathname(), $destPath);
        }
    }
}

// Bootstrap and run Laravel
require __DIR__ . '/../public/index.php';

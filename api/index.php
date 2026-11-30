<?php

/**
 * Vercel Serverless Function entry point for Laravel.
 * Since Vercel runtime filesystem is read-only (except /tmp),
 * we ensure required storage and cache directories exist in /tmp.
 */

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

// Copy initial seed/public files if /tmp storage is empty
$sourceStorage = __DIR__ . '/../storage/app/public';
$destStorage = $tmpStorage . '/app/public';
if (is_dir($sourceStorage) && is_dir($destStorage)) {
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($sourceStorage, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    foreach ($iterator as $item) {
        $destPath = $destStorage . DIRECTORY_SEPARATOR . $iterator->getSubPathname();
        if ($item->isDir()) {
            if (!is_dir($destPath)) {
                mkdir($destPath, 0755, true);
            }
        } elseif (!file_exists($destPath)) {
            @copy($item, $destPath);
        }
    }
}

// Ensure Laravel uses /tmp for storage
$_ENV['APP_STORAGE'] = $tmpStorage;
putenv("APP_STORAGE={$tmpStorage}");

// Forward request to standard Laravel public/index.php
require __DIR__ . '/../public/index.php';

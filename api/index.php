<?php

// Vercel serverless environment check
if (isset($_SERVER['VERCEL']) || isset($_ENV['VERCEL']) || env('VERCEL')) {
    $storagePath = '/tmp/storage';
    
    // Create folders if they do not exist
    $folders = [
        $storagePath,
        $storagePath . '/app',
        $storagePath . '/framework',
        $storagePath . '/framework/views',
        $storagePath . '/framework/cache',
        $storagePath . '/framework/sessions',
        $storagePath . '/logs'
    ];
    
    foreach ($folders as $folder) {
        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }
    }
    
    // Dynamically set env variables to bypass read-only filesystem limits
    putenv("VIEW_COMPILED_PATH={$storagePath}/framework/views");
    $_ENV['VIEW_COMPILED_PATH'] = "{$storagePath}/framework/views";
    
    putenv("SESSION_DRIVER=cookie");
    $_ENV['SESSION_DRIVER'] = 'cookie';

    putenv("LOG_CHANNEL=stderr");
    $_ENV['LOG_CHANNEL'] = 'stderr';
    
    putenv("CACHE_STORE=array");
    $_ENV['CACHE_STORE'] = 'array';
}

require __DIR__ . '/../public/index.php';

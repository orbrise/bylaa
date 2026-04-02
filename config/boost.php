<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Boost Master Switch
    |--------------------------------------------------------------------------
    |
    | Disable Boost in local admin to stop browser log posts to /_boost/browser-logs
    | from surfacing as 404 overlays during Inertia navigation.
    |
    */

    'enabled' => env('BOOST_ENABLED', false),

    'browser_logs_watcher' => env('BOOST_BROWSER_LOGS_WATCHER', false),

    'executable_paths' => [
        'php' => env('BOOST_PHP_EXECUTABLE_PATH'),
        'composer' => env('BOOST_COMPOSER_EXECUTABLE_PATH'),
        'npm' => env('BOOST_NPM_EXECUTABLE_PATH'),
        'vendor_bin' => env('BOOST_VENDOR_BIN_EXECUTABLE_PATH'),
        'current_directory' => env('BOOST_CURRENT_DIRECTORY_EXECUTABLE_PATH', base_path()),
    ],

];

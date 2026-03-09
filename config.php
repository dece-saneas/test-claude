<?php
/**
 * Configuration file for the application
 */

return [
    'app_name' => 'Test Claude App',
    'version' => '1.0.0',
    'debug' => true,
    'database' => [
        'host' => 'localhost',
        'port' => 3306,
        'user' => 'root',
        'password' => '',
        'database' => 'test_claude_db',
        'charset' => 'utf8mb4',
        'timezone' => '+00:00',
    ],
    'cache' => [
        'driver' => 'file',
        'ttl' => 3600,
    ],
];

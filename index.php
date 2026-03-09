<?php
/**
 * Main application entry point
 */

// Load configuration
$config = require 'config.php';

echo "Welcome to " . $config['app_name'] . " v" . $config['version'] . "\n";
echo "Debug mode: " . ($config['debug'] ? 'ON' : 'OFF') . "\n";

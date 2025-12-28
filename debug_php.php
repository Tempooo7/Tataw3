<?php
echo "PHP Version: " . phpversion() . "\n";
echo "Loaded Configuration File: " . php_ini_loaded_file() . "\n";
echo "Scan this dir for additional .ini files: " . php_ini_scanned_files() . "\n";
echo "extension_dir: " . ini_get('extension_dir') . "\n";
echo "mysqli loaded: " . (extension_loaded('mysqli') ? 'YES' : 'NO') . "\n";

if (!extension_loaded('mysqli')) {
    echo "Attempting to load mysqli manually...\n";
    // Try to load it dynamically (might fail if dl() is disabled or not supported)
    try {
        if (function_exists('dl')) {
            @dl('php_mysqli.dll');
            echo "After dl(): " . (extension_loaded('mysqli') ? 'YES' : 'NO') . "\n";
        } else {
            echo "dl() function not available.\n";
        }
    } catch (Throwable $e) {
        echo "Error loading: " . $e->getMessage() . "\n";
    }
}

echo "MYSQLI_STORE_RESULT defined: " . (defined('MYSQLI_STORE_RESULT') ? 'YES' : 'NO') . "\n";
if (defined('MYSQLI_STORE_RESULT')) {
    echo "Value: " . MYSQLI_STORE_RESULT . "\n";
}

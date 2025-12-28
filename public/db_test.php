<?php
header('Content-Type: text/plain');
echo "PHP Version: " . phpversion() . "\n";
echo "Loaded Configuration File: " . php_ini_loaded_file() . "\n";
echo "MySQLi Extension Loaded: " . (extension_loaded('mysqli') ? 'YES' : 'NO') . "\n";

if (extension_loaded('mysqli')) {
    echo "Attempting connection...\n";
    try {
        $mysqli = new mysqli('localhost', 'root', '2003', 'Tataw3');
        if ($mysqli->connect_error) {
            echo "Connection Failed: " . $mysqli->connect_error . "\n";
        } else {
            echo "Connection Success!\n";
        }
    } catch (Throwable $e) {
        echo "Connection Exception: " . $e->getMessage() . "\n";
    }
} else {
    echo "Cannot attempt connection: MySQLi missing.\n";
}

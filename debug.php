<?php
// debugging helper - enable full error reporting and show PHP info
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
echo "PHP error display enabled\n\n";
echo "phpversion: " . phpversion() . "\n";
echo "\n-- phpinfo --\n";
phpinfo();

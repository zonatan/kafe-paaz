<?php
echo "<h1>PHP GD Check</h1>";

if (extension_loaded('gd') && function_exists('gd_info')) {
    $gd_info = gd_info();
    echo "<p style='color: green;'>✓ GD Extension is LOADED</p>";
    echo "<pre>";
    print_r($gd_info);
    echo "</pre>";
} else {
    echo "<p style='color: red;'>✗ GD Extension is NOT loaded</p>";
}

if (extension_loaded('imagick')) {
    echo "<p style='color: green;'>✓ Imagick Extension is LOADED</p>";
} else {
    echo "<p style='color: orange;'>ℹ Imagick Extension is NOT loaded (this is OK, we'll use GD)</p>";
}
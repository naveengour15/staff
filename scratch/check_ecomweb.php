<?php
require 'vendor/autoload.php';
$class = 'App\\Models\\electronic\\EcomWebEnquiry';
if (class_exists($class)) {
    echo "Class exists\n";
} else {
    echo "Class NOT found\n";
}
?>

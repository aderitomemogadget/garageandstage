<?php

spl_autoload_register(function ($class_name) {
    require_once 'lib/' . $class_name . '.php';
});
$path = dirname(__FILE__) . '/../../core/';
require_once $path . 'core_files.php';
require_once 'configuration/identification.php';
require_once 'lib/lib_debug.php';
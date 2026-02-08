<?php

spl_autoload_register(function ($class) {
        $file = str_replace('\\', DIRECTORY_SEPARATOR, $class) . '.php';

        $basePath = dirname(dirname(__DIR__)) . DIRECTORY_SEPARATOR;
    $fullPath = $basePath . $file;

    if (file_exists($fullPath)) {
        require_once $fullPath;
    }
});

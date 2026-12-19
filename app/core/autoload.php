<?php

spl_autoload_register(function ($class) {

    $directories = [
        __DIR__ . '/classes/',
        __DIR__ . '/../Controllers/',
        __DIR__ . '/../Controllers/users/',
        __DIR__ . '/../Models/',
        __DIR__ . '/',
    ];

    foreach ($directories as $directory) {

        $file = $directory . $class . '.php';

        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

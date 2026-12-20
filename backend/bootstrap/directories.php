<?php

$directories = [
    'bootstrap/cache',
    'storage/framework/cache/data',
    'storage/framework/sessions',
    'storage/framework/views',
    'storage/logs',
    'storage/fonts',
];

foreach ($directories as $directory) {
    $path = dirname(__DIR__).'/'.$directory;
    if (!is_dir($path) && !mkdir($path, 0775, true)) {
        throw new RuntimeException("Не удалось создать каталог $path");
    }
}

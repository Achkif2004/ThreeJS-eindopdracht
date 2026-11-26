<?php

declare(strict_types=1);

spl_autoload_register(function (string $className): void {
    $classFile = __DIR__ . '/classes/' . str_replace('\\', '/', $className) . '.php';

    if (is_file($classFile)) {
        require $classFile;
    }
});

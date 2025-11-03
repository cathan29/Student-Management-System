<?php
spl_autoload_register(function ($class) {
    $base = __DIR__ . '/..';
    $paths = [
        $base . '/config/' . $class . '.php',
        $base . '/core/' . $class . '.php',
        $base . '/models/' . $class . '.php',
        $base . '/controllers/' . $class . '.php',
    ];
    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});
?>

<?php
spl_autoload(function ($class) {
    $paths = ["core", "App/Controllers", "App/Models"];
    foreach ($paths as $path) {
        $file = __DIR__ . "/../$path/$class.php";
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});
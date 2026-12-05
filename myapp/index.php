<?php

require_once "config/db_config.php";
function view($path, $data = [])
{
    $file = __DIR__ . "/views/" . $path . ".php";
    if (!is_file($file)) {
        die("View Not Found");
    }
    extract($data, EXTR_SKIP);
    ob_start();
    require $file;
    $content = ob_get_clean();
    require __DIR__ . "/views/layouts/layout.php";
}

function redirect($url = "")
{
    $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), "/");
    header("Location: " . $basePath . "/" . ltrim($url, "/"));
    exit;
}




// Controller Autoload
spl_autoload_register(function ($class) {
    $folders = [
        "models/",
        "controllers/"
    ];
    foreach ($folders as $folder) {
        $file = $folder . $class . ".php";
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

require_once "routes/web.php";

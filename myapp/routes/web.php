<?php

// Get URL
$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Remove project folder dynamically
$basePath = dirname($_SERVER['SCRIPT_NAME']);

$url = substr($url, strlen($basePath));

// URL segments
$segments = array_values(
    array_filter(explode("/", trim($url, "/")))
);


// Controller name
$controllerName = ucfirst($segments[0] ?? "student") . "Controller";

// Method name
$action = $segments[1] ?? "index";

// ID
$id = $segments[2] ?? null;


// Load Controller
if (!class_exists($controllerName)) {
    die("Controller Not Found: " . $controllerName);
}

$controller = new $controllerName();


// Check Method
if (!method_exists($controller, $action)) {
    die("Method Not Found: " . $action);
}

// Call Method
if ($id !== null) {
    $controller->$action($id);
} else {
    $controller->$action();
}
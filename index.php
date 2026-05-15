<?php

require_once 'app/models/ProductModel.php';

$url = $_GET['url'] ?? '';
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$url = explode('/', $url);

// DEFAULT CONTROLLER = HOME
$controllerName = !empty($url[0])
    ? ucfirst($url[0]) . 'Controller'
    : 'HomeController';

// DEFAULT ACTION
$action = $url[1] ?? 'index';

// PATH controller
$controllerPath = 'app/controllers/' . $controllerName . '.php';

// CHECK FILE
if (!file_exists($controllerPath)) {
    die("Controller not found: $controllerName");
}

require_once $controllerPath;

$controller = new $controllerName();

// CHECK METHOD
if (!method_exists($controller, $action)) {
    die("Action not found: $action");
}

// CALL METHOD (FIXED)
call_user_func_array([$controller, $action], array_slice($url, 2));
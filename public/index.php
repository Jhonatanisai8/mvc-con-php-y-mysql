<?php
require_once("../core/Autoloader.php");
$controller = $_GET['controller'] ?? 'user';
$action = $_GET['action'] ?? 'index';
$controllerName = ucfirst($controller) . 'Controller';
if (class_exists($controllerName)) {
    $controllerObject = new $controllerName();
    if (method_exists($controllerObject, $action)) {
        $controllerObject->$action();
    } else {
        die("La acción $action no existe en el controlador $controllerName.");
    }
} else {
    die("El controlador $controllerName no existe.");
}
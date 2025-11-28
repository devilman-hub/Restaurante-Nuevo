<?php
// index.php - Punto de entrada principal

session_start();

// Configuración de base de datos
require_once "config/db.php";

// Función autoload para cargar modelos y controladores automáticamente
spl_autoload_register(function ($class_name) {
    if (file_exists("controlador/$class_name.php")) {
        require_once "controlador/$class_name.php";
    } elseif (file_exists("modelo/$class_name.php")) {
        require_once "modelo/$class_name.php";
    }
});

// Manejo de rutas básicas
$controller = $_GET['c'] ?? 'home';
$action     = $_GET['a'] ?? 'index';

// Redirección al login si no hay sesión
if (!isset($_SESSION['user']) && $controller != 'auth') {
    header("Location: index.php?c=auth&a=login");
    exit;
}

// Instanciación del controlador
$controllerClass = ucfirst($controller) . 'Controller';
if (class_exists($controllerClass)) {
    $objController = new $controllerClass();

    // Llamada a la acción
    if (method_exists($objController, $action)) {
        $objController->$action();
    } else {
        echo "La acción '$action' no existe en el controlador '$controllerClass'.";
    }
} else {
    echo "El controlador '$controllerClass' no existe.";
}
?>
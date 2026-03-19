<?php
// Iniciar sesión
session_start();

// Cargar archivos necesarios
require_once '../vendor/autoload.php';
require_once '../app/config/config.php';

use app\core\App;

// Obtener la URL - si está vacía
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : 'auth/login';

// Si la URL está vacía después de limpiar
if (empty($url)) {
    $url = 'auth/login';
}

// Pequeña validación de seguridad
$url = filter_var($url, FILTER_SANITIZE_URL);

// Iniciar la aplicación
new App($url);
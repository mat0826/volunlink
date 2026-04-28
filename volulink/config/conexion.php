<?php
/**
* conexion.php - Archivo de conexión a la base de datos MySQL
* Utiliza MySQLi con manejo de errores y charset UTF-8
*/

// Definir constantes para la conexión
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'volulink');

// Crear conexión con charset UTF-8
$conexion = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Verificar si hay error en la conexión
if ($conexion->connect_error) {
    die("Error de conexión a la base de datos: " . $conexion->connect_error);
}

// Establecer charset UTF-8 para evitar problemas con tildes y caracteres especiales
$conexion->set_charset("utf8mb4");

// La variable $conexion está disponible para todos los archivos que incluyan este
?>
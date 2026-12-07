
<?php

// Configuración de la base de datos
$host = getenv('DB_HOST') ?: 'localhost';
$base = getenv('DB_NAME') ?: 'inventario';
$usuario = getenv('DB_USER') ?: 'root';

$contrasena = getenv('DB_PASSWORD');

if ($contrasena === false) {
    $contrasena = '';
}

try {

    $conexion = new PDO(
        "mysql:host=$host;dbname=$base;charset=utf8mb4",
        $usuario,
        $contrasena
    );

    $conexion->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $conexion->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

} catch (PDOException $e) {

    error_log($e->getMessage());
    die('Error de conexión con la base de datos.');

}

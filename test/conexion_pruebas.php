<?php

$servidor = getenv('DB_HOST') ?: 'localhost';
$baseDatos = getenv('DB_NAME') ?: 'inventariopruebas';
$usuario = getenv('DB_USER') ?: 'root';

$contrasena = getenv('DB_PASSWORD');

if ($contrasena === false) {
    $contrasena = '';
}

try {

    $conexion = new PDO(
        "mysql:host=$servidor;dbname=$baseDatos;charset=utf8mb4",
        $usuario,
        $contrasena,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

    return $conexion;

} catch (PDOException $e) {

    error_log($e->getMessage());
    die('Error al conectar con la base de datos de pruebas.');

}
<?php

require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/src/validaciones.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Obtener los datos del formulario
$nombre = $_POST['nombre'] ?? '';
$ubicacion = $_POST['ubicacion'] ?? '';
$cantidad = $_POST['cantidad'] ?? '';

// Comprobar que los datos tengan el tipo esperado
if (
    !is_string($nombre) ||
    !is_string($ubicacion) ||
    !is_string($cantidad)
) {
    header('Location: index.php?estado=incompleto');
    exit;
}

// Limpiar los datos
$nombre = trim($nombre);
$ubicacion = trim($ubicacion);
$cantidad = trim($cantidad);

// Verificar campos vacíos
if ($nombre === '' || $ubicacion === '' || $cantidad === '') {
    header('Location: index.php?estado=incompleto');
    exit;
}

// Validar el nombre del producto
if (!validarNombreProducto($nombre)) {
    header('Location: index.php?estado=nombre_invalido');
    exit;
}

// Validar la ubicación
if (!validarUbicacion($ubicacion)) {
    header('Location: index.php?estado=ubicacion_invalida');
    exit;
}

// Validar la cantidad
if (!validarCantidadProducto($cantidad)) {
    header('Location: index.php?estado=cantidad_invalida');
    exit;
}

// Guardar en la base de datos
try {

    $sentencia = $conexion->prepare(
        'INSERT INTO productos (nombre, ubicacion, cantidad)
         VALUES (:nombre, :ubicacion, :cantidad)'
    );

    $sentencia->execute([
        ':nombre' => $nombre,
        ':ubicacion' => $ubicacion,
        ':cantidad' => (int) $cantidad
    ]);

    header('Location: index.php?estado=guardado');
    exit;

} catch (PDOException $e) {

    error_log($e->getMessage());

    header('Location: index.php?estado=error');
    exit;
}
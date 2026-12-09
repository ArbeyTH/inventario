
<?php

$idSolicitud = bin2hex(random_bytes(8));
$inicioSolicitud = microtime(true);

function registrarEtapa(
    string $id,
    string $etapa,
    float $inicio
): void {
    $tiempoMs = round((microtime(true) - $inicio) * 1000, 2);

    $mensaje = date('c')
        . " | solicitud=$id"
        . " | etapa=$etapa"
        . " | transcurrido_ms=$tiempoMs"
        . PHP_EOL;

    error_log(
        $mensaje,
        3,
        __DIR__ . '/inventario-logs/eventos.log'
    );
}

require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/src/validaciones.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

registrarEtapa($idSolicitud, 'recepcion', $inicioSolicitud);

// Obtener los datos del formulario
$nombre = $_POST['nombre'] ?? '';
$ubicacion = $_POST['ubicacion'] ?? '';
$cantidad = $_POST['cantidad'] ?? '';
$precio = $_POST['precio'] ?? '';

// Comprobar que los datos tengan el tipo esperado
if (
    !is_string($nombre) ||
    !is_string($ubicacion) ||
    !is_string($cantidad) ||
    !is_string($precio)
) {
    header('Location: index.php?estado=incompleto');
    exit;
}

// Limpiar los datos
$nombre = trim($nombre);
$ubicacion = trim($ubicacion);
$cantidad = trim($cantidad);
$precio = trim($precio);

// Verificar campos vacíos
if (
    $nombre === '' ||
    $ubicacion === '' ||
    $cantidad === '' ||
    $precio === ''
) {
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

    $mensaje = date('c')
        . " | WARNING | solicitud=$idSolicitud"
        . " | Registro rechazado: cantidad invalida"
        . PHP_EOL;

    error_log(
        $mensaje,
        3,
        __DIR__ . '/inventario-logs/eventos.log'
    );

    header('Location: index.php?estado=cantidad_invalida');
    exit;
}

// Validar el precio
if (!validarPrecio($precio)) {

    $mensaje = date('c')
        . " | WARNING | solicitud=$idSolicitud"
        . " | Registro rechazado: precio invalido"
        . PHP_EOL;

    error_log(
        $mensaje,
        3,
        __DIR__ . '/inventario-logs/eventos.log'
    );

    header('Location: index.php?estado=precio_invalido');
    exit;
}

registrarEtapa(
    $idSolicitud,
    'validacion_correcta',
    $inicioSolicitud
);

// Guardar en la base de datos
try {

    $sentencia = $conexion->prepare(
        'INSERT INTO productos
        (nombre, ubicacion, cantidad, precio)
        VALUES
        (:nombre, :ubicacion, :cantidad, :precio)'
    );

    registrarEtapa(
        $idSolicitud,
        'inicio_insercion',
        $inicioSolicitud
    );

    $sentencia->execute([
        ':nombre' => $nombre,
        ':ubicacion' => $ubicacion,
        ':cantidad' => (int) $cantidad,
        ':precio' => $precio
    ]);

    // Registrar evento de producto guardado
    $mensaje = date('c')
        . " | solicitud=$idSolicitud"
        . " | INFO | Producto registrado correctamente"
        . PHP_EOL;

    error_log(
        $mensaje,
        3,
        __DIR__ . '/inventario-logs/eventos.log'
    );

    registrarEtapa(
        $idSolicitud,
        'envio_redireccion',
        $inicioSolicitud
    );

    header('Location: index.php?estado=guardado');
    exit;

} catch (PDOException $e) {

    error_log($e->getMessage());

    header('Location: index.php?estado=error');
    exit;
}

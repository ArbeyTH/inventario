
<?php

require_once __DIR__ . '/../src/validaciones.php';

$conexion = null;
$codigoSalida = 0;

try {

    /** @var PDO $conexion */
    $conexion = require __DIR__ . '/conexion_pruebas.php';

    echo "Conectado: Se conectó a la base inventariopruebas."
        . PHP_EOL;

    $conexion->beginTransaction();

    // ==========================================
    // PRUEBA I1: REGISTRO CON DATOS VÁLIDOS
    // ==========================================

    echo PHP_EOL . "--- Prueba I1: Datos válidos ---"
        . PHP_EOL;

    $nombre = 'Prueba';
    $ubicacion = 'Bodega';
    $cantidad = 5;
    $precio = '25.50';

    if (
        validarNombreProducto($nombre)
        && validarUbicacion($ubicacion)
        && validarCantidadProducto($cantidad)
        && validarPrecio($precio)
    ) {

        $consulta = $conexion->prepare(
            'INSERT INTO productos
            (nombre, ubicacion, cantidad, precio)
            VALUES
            (:nombre, :ubicacion, :cantidad, :precio)'
        );

        $consulta->execute([
            ':nombre' => $nombre,
            ':ubicacion' => $ubicacion,
            ':cantidad' => $cantidad,
            ':precio' => $precio
        ]);

        $id = $conexion->lastInsertId();

        echo "CORRECTO: inserción realizada. ID: $id"
            . PHP_EOL;

        $consulta = $conexion->prepare(
            'SELECT nombre, ubicacion, cantidad, precio
             FROM productos
             WHERE id = :id'
        );

        $consulta->execute([':id' => $id]);

        $producto = $consulta->fetch();

        if (
            $producto !== false
            && $producto['nombre'] === $nombre
            && $producto['ubicacion'] === $ubicacion
            && (int) $producto['cantidad'] === $cantidad
            && (string) $producto['precio'] === $precio
        ) {

            echo "CORRECTO: nombre, ubicación, cantidad y precio coinciden."
                . PHP_EOL;

        } else {

            echo "ERROR: producto no encontrado o datos diferentes."
                . PHP_EOL;

            $codigoSalida = 1;
        }

    } else {

        echo "ERROR: los datos válidos fueron rechazados."
            . PHP_EOL;

        $codigoSalida = 1;
    }

    // ==========================================
    // PRUEBA I2: REGISTRO CON DATOS INVÁLIDOS
    // ==========================================

    echo PHP_EOL . "--- Prueba I2: Datos inválidos ---"
        . PHP_EOL;

    $nombreInvalido = 'Producto';
    $ubicacionInvalida = 'Casa';
    $cantidadInvalida = 5;
    $precioInvalido = '-10';

    $antes = (int) $conexion->query(
        'SELECT COUNT(*) FROM productos'
    )->fetchColumn();

    $datosInvalidosRechazados =
        validarNombreProducto($nombreInvalido)
        && !validarUbicacion($ubicacionInvalida)
        && validarCantidadProducto($cantidadInvalida)
        && !validarPrecio($precioInvalido);

    if ($datosInvalidosRechazados) {

        echo "CORRECTO: ubicación y precio inválidos rechazados."
            . PHP_EOL;

    } else {

        echo "ERROR: los datos inválidos no fueron rechazados."
            . PHP_EOL;

        $codigoSalida = 1;
    }

    $despues = (int) $conexion->query(
        'SELECT COUNT(*) FROM productos'
    )->fetchColumn();

    if ($antes === $despues) {

        echo "CORRECTO: no se insertó ningún registro."
            . PHP_EOL;

    } else {

        echo "ERROR: se insertó un registro con datos inválidos."
            . PHP_EOL;

        $codigoSalida = 1;
    }

} catch (Throwable $error) {

    echo "ERROR: " . $error->getMessage() . PHP_EOL;

    $codigoSalida = 1;

} finally {

    if ($conexion !== null && $conexion->inTransaction()) {

        $conexion->rollBack();

        echo PHP_EOL . "Limpieza: inserciones de prueba eliminadas."
            . PHP_EOL;
    }
}

exit($codigoSalida);

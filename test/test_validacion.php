
<?php

require_once __DIR__ . '/../src/validaciones.php';

// Casos de prueba para nombre
$casosNombre = [
    ["Teclado", true],
    ["", false],
    ["      ", false],
    ["Mouse", true],
];

// Casos de prueba para cantidad
$casosCantidad = [
    [10, true],
    [0, true],
    [-5, false],
    ["abc", false],
];

// Casos de prueba para ubicación
$casosUbicacion = [
    ["Bodega", true],
    ["Local 123", true],
    ["Casa", false],
    ["Almacenamiento principal", false],
    ["     ", false],
];

// Casos de prueba para precio
$casosPrecio = [
    ["25.50", true],
    ["0", true],
    ["100", true],
    ["-5", false],
    ["12.999", false],
];

$total = 0;
$aprobadas = 0;
$fallidas = 0;

echo "====================================\n";
echo "RESULTADOS DE LAS PRUEBAS\n";
echo "====================================\n";

// Validación de nombre
echo "\n--- Validación de Nombre ---\n";

foreach ($casosNombre as [$entrada, $esperado]) {

    $total++;
    $obtenido = validarNombreProducto($entrada);

    $etiquetaEntrada = trim($entrada) === ''
        ? '"' . $entrada . '"'
        : $entrada;

    if ($obtenido === $esperado) {
        $aprobadas++;
        echo "$etiquetaEntrada: APROBADO\n";
    } else {
        $fallidas++;
        echo "$etiquetaEntrada: FALLIDO\n";
    }
}

// Validación de cantidad
echo "\n--- Validación de Cantidad ---\n";

foreach ($casosCantidad as [$entrada, $esperado]) {

    $total++;
    $obtenido = validarCantidadProducto($entrada);

    $etiquetaEntrada = is_string($entrada)
        ? '"' . $entrada . '"'
        : (string) $entrada;

    if ($obtenido === $esperado) {
        $aprobadas++;
        echo "$etiquetaEntrada: APROBADO\n";
    } else {
        $fallidas++;
        echo "$etiquetaEntrada: FALLIDO\n";
    }
}

// Validación de ubicación
echo "\n--- Validación de Ubicación ---\n";

foreach ($casosUbicacion as [$entrada, $esperado]) {

    $total++;
    $obtenido = validarUbicacion($entrada);

    $etiquetaEntrada = '"' . $entrada . '"';

    if ($obtenido === $esperado) {
        $aprobadas++;
        echo "$etiquetaEntrada: APROBADO\n";
    } else {
        $fallidas++;
        echo "$etiquetaEntrada: FALLIDO\n";
    }
}

// Validación de precio
echo "\n--- Validación de Precio ---\n";

foreach ($casosPrecio as [$entrada, $esperado]) {

    $total++;
    $obtenido = validarPrecio($entrada);

    if ($obtenido === $esperado) {
        $aprobadas++;
        echo "$entrada: APROBADO\n";
    } else {
        $fallidas++;
        echo "$entrada: FALLIDO\n";
    }
}

// Resumen
echo "\n====================================\n";
echo "RESUMEN DE PRUEBAS\n";
echo "====================================\n";
echo "Pruebas realizadas: $total\n";
echo "Aprobadas: $aprobadas\n";
echo "Fallidas: $fallidas\n";

if ($fallidas > 0) {
    echo "\nRESULTADO: EXISTEN PRUEBAS FALLIDAS\n";
    exit(1);
}

echo "\nRESULTADO: TODAS LAS PRUEBAS FUERON APROBADAS\n";

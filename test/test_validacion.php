<?php

require_once __DIR__ . '/../src/validaciones.php';

$casosNombre = [
    ["Teclado", true],
    ["", false],
    ["      ", false],
    ["Mouse", true],
];

$casosCantidad = [
    [10, true],
    [0, true],
    [-5, false],
    ["abc", false],
];

$casosUbicacion = [
    ["Bodega", true],
    ["Local 123", true],
    ["Casa", false],
    ["Almacenamiento principal", false],
    ["     ", false],
];

$total = 0;
$aprobadas = 0;
$fallidas = 0;

echo "RESULTADOS DE LAS PRUEBAS\n\n";

// Validación de nombre
echo "--- Validación de Nombre ---\n";

foreach ($casosNombre as [$entrada, $esperado]) {

    $total++;

    $obtenido = validarNombreProducto($entrada);

    $etiquetaEntrada = ($entrada === '' || trim($entrada) === '')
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
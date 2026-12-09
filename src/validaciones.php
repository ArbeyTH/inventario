
<?php

function validarNombreProducto(string $nombre): bool
{
    $nombre = trim($nombre);

    $longitud = mb_strlen($nombre, 'UTF-8');

    return $longitud >= 3 && $longitud <= 50;
}

function validarNombre(string $nombre): bool
{
    return validarNombreProducto($nombre);
}

function validarCantidadProducto($cantidad): bool
{
    if (!is_int($cantidad) && !is_string($cantidad)) {
        return false;
    }

    return filter_var(
        $cantidad,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 0]]
    ) !== false;
}

function validarUbicacion(string $ubicacion): bool
{
    $ubicacion = trim($ubicacion);

    $longitud = mb_strlen($ubicacion, 'UTF-8');

    return $longitud >= 5 && $longitud <= 20;
}

// Validar el precio del producto
function validarPrecio($precio): bool
{
    if (!is_string($precio) && !is_int($precio) && !is_float($precio)) {
        return false;
    }

    $precio = trim((string) $precio);

    return preg_match('/^\d{1,8}(\.\d{1,2})?$/', $precio) === 1;
}
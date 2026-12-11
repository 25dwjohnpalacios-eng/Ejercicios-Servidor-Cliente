<?php

// Devuelve una respuesta en formato JSON.
function json_respuesta(array $cuerpo, int $estado = 200): never
{
    header('Content-Type: application/json; charset=utf-8');
    http_response_code($estado);

    echo json_encode(
        $cuerpo,
        JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
    );

    exit;
}

// Devuelve un mensaje de error.
function error_respuesta(string $mensaje, int $estado): never
{
    json_respuesta([
        'ok' => false,
        'error' => ['mensaje' => $mensaje]
    ], $estado);
}

// Comprueba que un valor sea un número entero válido.
function entero(mixed $valor, int $minimo = 1): ?int
{
    if (!is_int($valor) && !is_string($valor)) {
        return null;
    }

    $n = filter_var($valor, FILTER_VALIDATE_INT);

    return $n !== false && $n >= $minimo
        && $n <= 2147483647 ? $n : null;
}

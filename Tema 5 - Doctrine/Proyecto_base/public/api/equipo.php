<?php

use App\Entity\Equipo;

// Cargamos el EntityManager de Doctrine.
$em = require __DIR__ . '/../../bootstrap.php';

// Cargamos las funciones comunes.
require __DIR__ . '/_comun.php';

// Recogemos el ID mediante GET.
$id = entero($_GET['id'] ?? null);

// Comprobamos que el ID sea válido.
if ($id === null) {
    error_respuesta('Indica un ID válido.', 400);
}

// Buscamos el equipo por su ID.
$equipo = $em->find(Equipo::class, $id);

// Comprobamos si existe el equipo.
if ($equipo === null) {
    error_respuesta('Equipo inexistente.', 404);
}

// Recogemos los datos del equipo.
$datos = [
    'id' => $equipo->getId(),
    'nombre' => $equipo->getNombre(),
    'ciudad' => $equipo->getCiudad(),
    'fundacion' => $equipo->getFundacion(),
    'socios' => $equipo->getSocios()
];

// Devolvemos los datos en formato JSON.
json_respuesta([
    'ok' => true,
    'datos' => $datos
]);

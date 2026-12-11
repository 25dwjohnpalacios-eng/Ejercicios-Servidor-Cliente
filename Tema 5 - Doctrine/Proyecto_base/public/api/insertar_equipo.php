<?php

use App\Entity\Equipo;

// Cargamos el EntityManager de Doctrine.
$em = require __DIR__ . '/../../bootstrap.php';

// Cargamos las funciones comunes.
require __DIR__ . '/_comun.php';

// Comprobamos que la petición sea POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    error_respuesta('Usa el método POST.', 405);
}

// Recogemos los datos del formulario.
$nombre = $_POST['nombre'] ?? '';
$fundacion = entero($_POST['fundacion'] ?? null);
$socios = entero($_POST['socios'] ?? null, 0);
$ciudad = $_POST['ciudad'] ?? '';

// Validamos el nombre.
if (!is_string($nombre) || trim($nombre) === '' || mb_strlen(trim($nombre)) > 100) {
    error_respuesta('Introduce un nombre válido.', 400);
}

// Validamos el año de fundación.
if ($fundacion === null || $fundacion > date('Y')) {
    error_respuesta('Introduce un año válido.', 400);
}

// Validamos el número de socios.
if ($socios === null) {
    error_respuesta('Introduce un número de socios válido.', 400);
}

// Validamos la ciudad.
if (!is_string($ciudad) || trim($ciudad) === '' || mb_strlen(trim($ciudad)) > 100) {
    error_respuesta('Introduce una ciudad válida.', 400);
}

// Creamos un nuevo objeto Equipo.
$equipo = new Equipo(trim($nombre));

// Asignamos los valores a sus propiedades.
$equipo->setFundacion($fundacion);
$equipo->setSocios($socios);
$equipo->setCiudad(trim($ciudad));

// Registramos el objeto en Doctrine.
$em->persist($equipo);

// Guardamos el equipo en la base de datos.
$em->flush();

// Devolvemos el ID generado.
json_respuesta([
    'ok' => true,
    'datos' => [
        'id' => $equipo->getId()
    ]
], 201);

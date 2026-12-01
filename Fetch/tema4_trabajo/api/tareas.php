<?php
session_start();

header('Content-Type: application/json');

if (isset($_SESSION['tareas']) && count($_SESSION['tareas']) > 0) {
    http_response_code(200);

    echo json_encode([
        'ok' => true,
        'datos' => $_SESSION['tareas']
    ]);  
}
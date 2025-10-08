<?php
include_once "cors.php";
include_once "funciones.php";

// Decodificar el JSON recibido
$usuario = json_decode(file_get_contents("php://input"));

if (!$usuario) {
    // Si JSON no es válido
    echo json_encode(false);
    exit;
}

// Llamar a la función correcta para guardar el usuario
$resultado = guardarUsuario($usuario);

// Devolver siempre JSON
echo json_encode($resultado);
?>

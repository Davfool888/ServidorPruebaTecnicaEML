<?php
include_once "cors.php";

// Decodificar el JSON recibido
$usuario = json_decode(file_get_contents("php://input"));

// Incluir funciones
include_once "funciones.php";

// Actualizar el usuario
$resultado = actualizarUsuario($usuario);

// Devolver resultado como JSON
echo json_encode($resultado);

<?php
include_once "cors.php";

if (!isset($_GET["id"])) {
    echo json_encode(null);
    exit;
}

$id = $_GET["id"];

include_once "funciones.php";

// Llamar a la función correcta para obtener un usuario
$usuario = obtenerUsuarioPorId($id);

// Devolver siempre JSON
echo json_encode($usuario);
?>

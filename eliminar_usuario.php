<?php
include_once "cors.php";

// Verificar que se haya enviado el ID
if (!isset($_GET["id"])) {
    echo json_encode(null);
    exit;
}

$id = $_GET["id"];

// Incluir funciones
include_once "funciones.php";

// Eliminar el usuario
$ok = eliminarUsuario($id);

// Devolver resultado como JSON
echo json_encode($ok);

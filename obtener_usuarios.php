<?php
include_once "cors.php";
include_once "funciones.php";

// Obtener todos los usuarios usando la función correcta
$usuarios = obtenerUsuarios();

// Devolver siempre JSON
echo json_encode($usuarios);
?>




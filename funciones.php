<?php
// funciones.php actualizado para la tabla 'usuarios' en la base de datos 'UserBase'

function eliminarUsuario($id)
{
    $bd = obtenerConexion();
    $sentencia = $bd->prepare("DELETE FROM usuarios WHERE id = ?");
    return $sentencia->execute([$id]);
}

function actualizarUsuario($usuario)
{
    $bd = obtenerConexion();
    // Actualizamos nombre, apellido, telefono, email y fecha de última modificación
    $sentencia = $bd->prepare("
        UPDATE usuarios 
        SET nombre = ?, apellido = ?, telefono = ?, email = ?, ultima_modificacion = NOW() 
        WHERE id = ?
    ");
    return $sentencia->execute([$usuario->nombre, $usuario->apellido, $usuario->telefono, $usuario->email, $usuario->id]);
}

function obtenerUsuarioPorId($id)
{
    $bd = obtenerConexion();
    $sentencia = $bd->prepare("
        SELECT id, nombre, apellido, telefono, email, fecha_registro, ultima_modificacion
        FROM usuarios 
        WHERE id = ?
    ");
    $sentencia->execute([$id]);
    return $sentencia->fetchObject();
}

function obtenerUsuarios()
{
    $bd = obtenerConexion();
    $sentencia = $bd->query("
        SELECT id, nombre, apellido, telefono, email, fecha_registro, ultima_modificacion
        FROM usuarios
        ORDER BY nombre ASC
    ");
    return $sentencia->fetchAll();
}

function guardarUsuario($usuario)
{
    $bd = obtenerConexion();
    // La fecha de registro se llena automáticamente con DEFAULT CURRENT_TIMESTAMP
    $sentencia = $bd->prepare("
        INSERT INTO usuarios(nombre, apellido, telefono, email) 
        VALUES (?, ?, ?, ?)
    ");
    return $sentencia->execute([$usuario->nombre, $usuario->apellido, $usuario->telefono, $usuario->email]);
}

function obtenerVariableDelEntorno($key)
{
    if (defined("_ENV_CACHE")) {
        $vars = _ENV_CACHE;
    } else {
        $file = "env.php";
        if (!file_exists($file)) {
            throw new Exception("El archivo de las variables de entorno ($file) no existe. Favor de crearlo");
        }
        $vars = parse_ini_file($file);
        define("_ENV_CACHE", $vars);
    }
    if (isset($vars[$key])) {
        return $vars[$key];
    } else {
        throw new Exception("La clave especificada (" . $key . ") no existe en el archivo de las variables de entorno");
    }
}

function obtenerConexion()
{
    $password = obtenerVariableDelEntorno("MYSQL_PASSWORD");
    $user = obtenerVariableDelEntorno("MYSQL_USER");
    $dbName = obtenerVariableDelEntorno("MYSQL_DATABASE_NAME");
    $database = new PDO('mysql:host=localhost;dbname=' . $dbName, $user, $password);
    $database->query("set names utf8;");
    $database->setAttribute(PDO::ATTR_EMULATE_PREPARES, FALSE);
    $database->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $database->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
    return $database;
}
?>

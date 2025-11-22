<?php

require_once("../../../clases/class_usuario.php");

$conexion = new Usuario();

$token_id = $_POST["id"];

$resultado = $conexion->eliminarUsuario($token_id);

?>
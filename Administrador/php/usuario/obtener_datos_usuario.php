<?php

require_once("../../../clases/class_usuario.php");

$conexion = new Usuario();

$token_id = $_POST["id"];

echo json_encode($conexion->obtenerDatosUsuario($token_id));

?>
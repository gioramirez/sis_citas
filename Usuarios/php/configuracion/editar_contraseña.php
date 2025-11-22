<?php

require_once("../../../clases/class_configuracion_usuario.php");

$conexion = new Configuracion();

$pass = password_hash($_POST['contraseña'], PASSWORD_BCRYPT);
$token_id = $_POST["id"];

$resultado = $conexion->editarContraseña($pass,$token_id); //muestra 1 - Correcto

?>
<?php

require_once("../../../clases/class_configuracion_admin.php");

$conexion = new configuracion();

$pass = password_hash($_POST['pass'], PASSWORD_BCRYPT);
$token_id = $_POST["id"];

$resultado = $conexion->editarContraseña($pass,$token_id); //muestra 1 - Correcto




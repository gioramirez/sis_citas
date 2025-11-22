<?php
session_start();
require_once("../../../clases/class_citas.php");

$conexion = new Citas();

$token_id_cita = $_POST["id"];

$resultado = $conexion->eliminarCitas($token_id_cita); //muestra 1 - Correcto

?>
<?php

require_once("../../../clases/class_citas.php");

$conexion = new Citas();


$estado = $_POST["estado"];
$token_id_cita  = $_POST["id"];

$resultado = $conexion->actualizarEstado($estado,$token_id_cita); //muestra 1 - Correcto

?>
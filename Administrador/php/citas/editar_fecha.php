<?php
session_start();
require_once("../../../clases/class_citas.php");

$conexion = new Citas();

$fecha = $_POST["fecha"];
$resultado = $conexion->editarFecha($fecha); //muestra 1 - Correcto

?>
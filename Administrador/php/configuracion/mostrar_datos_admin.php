<?php
session_start();
require_once("../../../clases/class_configuracion_admin.php");

$conexion = new configuracion();

$idUsuario = $_SESSION["id_usuario"];

echo json_encode($conexion->mostrarDatosAdmin($idUsuario));

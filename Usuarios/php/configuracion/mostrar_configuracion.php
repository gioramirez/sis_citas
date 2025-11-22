<?php
session_start();
require_once("../../../clases/class_configuracion_usuario.php");

$conexion = new configuracion();

$id_Usuario = $_SESSION["id_usuario"];

echo json_encode($conexion->mostrarUsuarioConfiguracion($id_Usuario));

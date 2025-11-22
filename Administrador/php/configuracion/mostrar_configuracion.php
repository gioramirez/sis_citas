<?php

require_once("../../../clases/class_configuracion_admin.php");

$conexion = new configuracion();

echo json_encode($conexion->mostrarconfiguracion());

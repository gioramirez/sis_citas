<?php

require_once("../../../clases/class_citas.php");

$conexion = new Citas();


echo json_encode($conexion->obtenerDatosFecha());



?>
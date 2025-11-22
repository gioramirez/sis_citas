<?php

require_once("../../../clases/class_citas.php");

$conexion = new Citas();

$token_id_cita = $_POST["id"];

echo json_encode($conexion->obtenerDatosCita($token_id_cita));



?>
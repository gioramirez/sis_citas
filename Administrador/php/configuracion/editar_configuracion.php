<?php

require_once("../../../clases/class_configuracion_admin.php");

$conexion = new configuracion();

$semana = $_POST["semana"];
$intervalo = $_POST["intervalo"];
$inicio = $_POST["inicio"];
$fin = $_POST["fin"];

$resultado = $conexion->editarConfiguracion($semana,$intervalo,$inicio,$fin); //muestra 1 - Correcto

$intervaloHora = $conexion->intervaloHora($inicio,$fin,$intervalo);

$conexion->eliminarHoras();

foreach($intervaloHora as $valor){    
     $conexion->insertarHoras($valor);
}



?>


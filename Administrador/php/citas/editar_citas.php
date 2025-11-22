<?php

require_once("../../../clases/class_citas.php");

$conexion = new Citas();


$token_id_cita = $_POST["id"];
$fecha = $_POST["fecha"];
$hora = $_POST["hora"];

$horaDuplicada = $conexion->horaCitaDuplicada($hora,$fecha);

if(count($horaDuplicada) > 0){
    echo "2"; //muestra 2 si hay cita duplicada

}else{
    $resultado = $conexion->editarCitas($fecha,$hora,$token_id_cita); //muestra 1 - Correcto
}


?>
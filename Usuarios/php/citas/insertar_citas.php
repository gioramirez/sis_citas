<?php
session_start();
require_once("../../../clases/class_citas.php");
require_once("../../../clases/class_encriptar.php");

$conexion = new Citas();
$encriptar = new Encriptar();

$fecha = $_POST["fecha"];
$hora = $_POST["hora"];
$idUsuario = $_SESSION["id_usuario"];

$numTicket = $conexion->numeroTicket();

if($numTicket){

    foreach($numTicket as $fila){    
        $Ticket=$fila["id_Cita"]+1;
    
    }
}else{
    $Ticket = 1;
}

$idTicket = "TKN".$Ticket;

//token_id
$token_id=$encriptar->encriptar_desincriptar("encriptar",$idTicket);


$citaDuplicada = $conexion->citasDuplicadas($idUsuario);

$horaDuplicada = $conexion->horaCitaDuplicada($hora,$fecha);


if($citaDuplicada){
    echo "3"; //muestra 3 si hay cita duplicada
}else{
    if($horaDuplicada){
        echo "2"; //muestra 2 si hay hora duplicada
    }else{
        $resultado = $conexion->insertarCitas($idTicket,$token_id,$fecha,$hora,$idUsuario); // muestra 1 - Correcto   
    }
    
}





?>
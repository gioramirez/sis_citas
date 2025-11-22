<?php

require_once("../../../clases/class_configuracion_usuario.php");

$conexion = new Configuracion();

$correo = $_POST["correo"];
$token_id = $_POST["id"];

$verificar = $conexion->verificarCorreoEditar($correo,$token_id);

if($verificar){
    $resultado = $conexion->editarInformacion($correo,$token_id); //muestra 1 - Correcto
}else{
    $verificarCorreoExistente = $conexion->verificarCorreo($correo); 
    
    if($verificarCorreoExistente){
        echo "2"; //correo ya existe
    }else{
        $resultado = $conexion->editarInformacion($correo,$token_id);
    }
}


?>
<?php 
require_once("../../../clases/class_usuario.php");

$conexion = new Usuario();

$token_id = $_POST["token_id"];
$correo = $_POST["correo"];


$verificar = $conexion->verificarCorreoEditar($correo,$token_id);

if($verificar){
    $resultado = $conexion->editarUsuario($correo,$token_id); //muestra 1 - Correcto
}else{
    $verificarCorreoExistente = $conexion->verificarCorreo($correo); 
    
    if($verificarCorreoExistente){
        echo "2"; //muestra 2 si el correo existe
    }else{
        $resultado = $conexion->editarUsuario($correo,$token_id); //muestra 1 - Correcto
    }
}



/*$token = $conexion->obtenerToken($token_id);

if($token == false){
    echo "Ha ocurrido un error";
}
else{

    if($token["token_id"] == $token_id){
        $resultado = $conexion->editarUsuario($telefono,$correo,$token_id);
   }
    else{
        echo "Ha ocurrido un error";
    }

}*/





 ?>
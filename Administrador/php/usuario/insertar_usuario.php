<?php

require_once("../../../clases/class_usuario.php");
require_once("../../../clases/class_encriptar.php");

$conexion = new Usuario();
$encriptar = new Encriptar();


$usuario = $_POST["usuario"];
$token_id=$encriptar->encriptar_desincriptar("encriptar",$usuario);
$pass = password_hash($_POST['contraseña'], PASSWORD_BCRYPT);
$nombre = $_POST["nombre"];
$apellido = $_POST["apellido"];
$correo = $_POST["correo"];

$comprobarUsuario = $conexion->comprobarUsuarioDisponible($usuario);
$verificarCorreoExistente = $conexion->verificarCorreo($correo);

if($comprobarUsuario){
    echo "error"; //muestra 2 si el usuario existe
}
else if($verificarCorreoExistente){
    echo "3"; //muestra 3 si el correo existe
}
else{
    $resultado = $conexion->insertarUsuario($usuario,$token_id,$pass,$nombre,$apellido,$correo); //muestra 1 - Correcto
}



?>
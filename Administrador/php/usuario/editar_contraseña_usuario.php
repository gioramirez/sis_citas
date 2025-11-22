<?php 
require_once("../../../clases/class_usuario.php");

$conexion = new Usuario();

$pass = password_hash($_POST['contraseña'], PASSWORD_BCRYPT);
$token_id = $_POST["token_id"];

$token = $conexion->obtenerToken($token_id);

if($token == false){
    echo "Ha ocurrido un error";
}
else{

    if($token["token_id"] == $token_id){
        $resultado = $conexion->editarContraseñaUsuario($pass,$token_id);
   }
    else{
        echo "Ha ocurrido un error";
    }

}





 ?>
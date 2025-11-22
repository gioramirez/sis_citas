<?php 

require_once("../../clases/class_login.php");

$conexion = new Login();

$id_Usuario = $_POST["id_Usuario"];
$contraseña = password_hash($_POST['contraseña'], PASSWORD_BCRYPT);
$tokenclave = $_POST["tokenclave"];


$verificar = $conexion->verificarTokenClave($tokenclave,$id_Usuario);

if($verificar){
    $resultado = $conexion->actualizarContraseña($contraseña,$tokenclave,$id_Usuario);
}else{
    echo "0";
}


?>
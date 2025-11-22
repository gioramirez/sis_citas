<?php 
require_once("../../clases/class_login.php");
require_once("../../clases/class_encriptar.php");

$conexion = new Login();
$encriptar = new Encriptar();

    $usuario = $_POST["usuario"];
    $token_id=$encriptar->encriptar_desincriptar("encriptar",$usuario);
    $pass = password_hash($_POST['contraseña'], PASSWORD_BCRYPT);
    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];    
    $correo = $_POST["correo"];

    $res = $conexion->comprobarUsuarioDisponible($usuario);
    $res2 = $conexion->verificarCorreo($correo);

    if($res){
        echo "error";
    }
    else if($res2){
        echo "3";
    }
    else{
        $resultado = $conexion->insertarUsuario($usuario,$token_id,$pass,$nombre,$apellido,$correo);
    }
    
    
    



?>
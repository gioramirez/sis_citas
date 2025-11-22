<?php 
require_once("../../../clases/class_login.php");

$conexion = new Login();

$usuario = $_POST["usuario"];

$resultado = $conexion->comprobarUsuarioDisponible($usuario);


if(count($resultado) > 0){
    echo '<div class="alert alert-danger">El nombre de usuario ya existe .</div>

    <script>
    $("#btn_registro").attr("disabled", true);

    </script>
    
    ';
}else{
    echo '<script>
    $("#btn_registro").attr("disabled", false);

    </script>';
}


?>
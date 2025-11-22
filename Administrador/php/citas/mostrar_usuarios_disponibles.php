<?php

require_once("../../../clases/class_citas.php");

$conexion = new Citas();


$resultado = $conexion->mostrarUsuariosDisponibles();

foreach ($resultado as $fila) {

    $salida.='

    <option value='.$fila["id_usuario"].'>'.$fila["usuario"].' &nbsp; '.$fila["nombre"].' '.$fila["apellido"].' </option>		

    ';


}

echo $salida;

?>
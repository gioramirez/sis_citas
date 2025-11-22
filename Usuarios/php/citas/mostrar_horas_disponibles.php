<?php

require_once("../../../clases/class_citas.php");

$conexion = new Citas();

date_default_timezone_set('America/El_Salvador'); //zona

$salida = '';

$fecha = $_POST["fecha"];
$fec = date('d-m-Y'); //fecha del servidor
$hora = date('G:i'); //hora del servidor


if($fec == $fecha){
    $resultado = $conexion->mostrarHorasActualesDisponibles($fecha,$hora); //fecha y hora actual
}
else{
    $resultado = $conexion->mostrarHorasDisponibles($fecha); //próximos días
}


if($resultado){



foreach ($resultado as $fila) {    

    $salida.='

    <option value='.$fila["hora"].'>'.$fila["hora"].'</option>		

    ';


}

echo $salida;

}else{
    $salida.='

    <option disabled>No hay Horas Disponibles</option>		

    ';

    echo $salida;
  
}

?>
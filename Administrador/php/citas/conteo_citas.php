<?php

require_once("../../../clases/class_citas.php");

$conexion = new Citas();

$salida = '';

date_default_timezone_set('America/El_Salvador');
$fecha = date("d-m-Y");

$citasPendientes = $conexion->conteoCitasPendientes($fecha);

$citasConfirmadas = $conexion->conteoCitasConfirmadas($fecha);



foreach ($citasPendientes as $fila) {
    $pendientes = $fila["num_citas_pendientes"];
 
}
foreach ($citasConfirmadas as $fila) {
    $confirmadas = $fila["num_citas_confirmadas"];
 
}


$salida .= '

<div class="row py-3">
<div class="col-md-4 d-flex flex-column justify-content-around">
    <div>
        <h6 class="fw-bold text-uppercase text-danger op-8">Citas Pendientes</h6>
        <h3 class="fw-bold">'.$pendientes.'</h3>
    </div>
    <div>
        <h6 class="fw-bold text-uppercase text-success op-8">Citas Confirmadas</h6>
        <h3 class="fw-bold">'.$confirmadas.'</h3>
    </div>
</div>

</div>


';


echo $salida;
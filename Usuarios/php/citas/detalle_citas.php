<?php
session_start();
require_once("../../../clases/class_citas.php");

$conexion = new Citas();

$salida = '';

$idUsuario = $_SESSION["id_usuario"];

$resultado = $conexion->detalleCitas($idUsuario);


$salida .= '
		
			<table id="tbl_detalle_citas" class="table table-striped table-bordered rounded" style="width:100%">


        <tbody>


	';

if ($resultado) {


    foreach ($resultado as $fila) {

        $salida .= '
        <tr>
            <td>&nbsp;TICKET:</td>
            <td>' . $fila["id_Ticket"] . '</td>
         </tr>    
        <tr>
            <td>&nbsp;Nombre:</td>
            <td>' . $fila["nombre"] . ' ' . $fila["apellido"] . '</td>
        </tr>
        <tr>
            <td>&nbsp;Fecha:</td>
            <td>' . $fila["fecha"] . '</td>
        </tr>
        <tr>
            <td>&nbsp;Hora:</td>
            <td>' . $fila["hora"] . '</td>
        </tr>
        <tr>
            <td>&nbsp;Estado:</td>
            <td>' . $fila["estado"] . '</td>
        </tr>

        
    
            ';
    }

    $salida .= '</tbody>

       
    
                </table>
    
                <a href="php/tickets/ticket.php" class="float-right mr-3 btn btn-success btn-sm" ><i class="fas fa-file-download"></i> Ticket</a>
                <button type="button" class="float-right mr-3 btn btn-danger btn-sm" onclick="alertEliminarCita(\''.$fila["token_id_cita"].'\')"><i class="fas fa-times"></i> Cancelar Cita</button>
                <button type="button" class="float-right mr-3 btn btn-warning btn-sm" id="idmod" data-toggle="modal" data-target="#modalEditarCita" onclick="obtenerDatosCita(\''.$fila["token_id_cita"].'\')" >Editar Cita</button>
            		
                <script>                
                $("#sfecha").attr("disabled", true);
                $("#hora").attr("disabled", true);
                $("#btn_agregar_citas").attr("disabled", true);
                </script>

                ';

    echo $salida;
}else{    
    echo "<h3 class='text-center mt-3'>No hay Cita Registrada</h3>";
}



?>




<script type="text/javascript">
    $(document).ready(function() {
        $('#tbl_detalle_citas').DataTable({
            "searching": false,
            responsive: true
        });

    });
</script>
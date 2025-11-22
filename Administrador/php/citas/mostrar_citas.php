

<?php 

require_once("../../../clases/class_citas.php");

$conexion = new Citas();
date_default_timezone_set('America/El_Salvador');

$salida = '';

$ticket = $_POST['ticket'] ?? '';
$fecha  = $_POST['fecha'] ?? '';
$estado = $_POST['estado'] ?? '';

$filtros = [
    'ticket' => $ticket,
    'fecha'  => $fecha,
    'estado' => $estado,
];

$resultado = $conexion->buscarCitas($filtros);

$salida .= '
		
			<table id="tbl_citas_pendientes" class="table table-striped table-bordered rounded" style="width:100%">
        <thead>
            <tr>
                <th>Ticket</th>
                <th>Nombre</th>
                <th>Apellido</th>                
                <th>Fecha</th>
                <th>Hora</th>
                <th>Estado</th>              
                <th>Acciones</th>
                
            </tr>
        </thead>

        <tbody>


	';      
    
    
    if($resultado){

        foreach ($resultado as $fila) {

            // Badge dinámico según estado
            $color = match ($fila["estado"]) {
                'Pendiente'  => 'badge-warning',
                'Cancelado'  => 'badge-danger',
                'Confirmado' => 'badge-success',
                default      => 'badge-secondary'
            };

            $salida.='
    
                <tr>
                    <td>'.$fila["id_ticket"].'</td>                    
                    <td>'.$fila["nombre"].'</td>
                    <td>'.$fila["apellido"].'</td>                    
                    <td>'.$fila["fecha"].'</td>
                    <td>'.$fila["hora"].'</td>
                    <td><span class="badge ' . $color . '">' . htmlspecialchars($fila["estado"]) . '</span></td>
                    <td>
                    
                    <button type="button" class="float-right mr-3 btn btn-danger btn-sm" onclick="alertEliminarCita(\''.$fila["token_id_cita"].'\')"><i class="fas fa-times"></i></button>
                    <button type="button" class="float-right mr-3 btn btn-success btn-sm" id="idmod" data-toggle="modal" data-target="#modalEstado" onclick="obtenerDatosCita(\''.$fila["token_id_cita"].'\')" ><i class="fas fa-edit"></i>Estado</button>	
                    <button type="button" class="float-right mr-3 btn btn-warning btn-sm" id="idmod" data-toggle="modal" data-target="#modalEditarCita" onclick="obtenerDatosCita(\''.$fila["token_id_cita"].'\')" >Editar</button>	                       
                    </td>																
                </tr>
    
            ';
    
    
        }
    
        $salida.='</tbody>
    
                </table>
    
            		
    
                ';
    
        echo $salida;
   
    }else{
        echo "<h4 class='text-center'>No hay Resultados</h4>";
    }



?>




<script type="text/javascript">
	$(document).ready(function() {
    $('#tbl_citas_pendientes').DataTable({ 
    	"searching": false ,
    	responsive: true 	
    });

});
</script>

<?php 
session_start();
require_once("../../../clases/class_citas.php");

$conexion = new Citas();

$salida = '';
$idUsuario = $_SESSION["id_usuario"];

$resultado = $conexion->historialCitas($idUsuario);


$salida .= '
		
			<table id="tbl_historial_citas" class="table table-striped table-bordered rounded" style="width:100%">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Estado</th>
                
            </tr>
        </thead>

        <tbody>


	';    

        foreach ($resultado as $fila) {
            $estado = $fila["estado"];
            $salida.='
    
                <tr>                    
                    <td>'.$fila["nombre"].'</td>
                    <td>'.$fila["apellido"].'</td>
                    <td>'.$fila["fecha"].'</td>
                    <td>'.$fila["hora"].'</td>
                    <td><span class="badge badge-success">'.$fila["estado"].'</span></td>                   
																
                </tr>
    
            ';
    
    
        }
    
        $salida.='</tbody>
    
                </table>
    
            		
    
                ';
    
        echo $salida;




?>




<script type="text/javascript">
	$(document).ready(function() {
    $('#tbl_historial_citas').DataTable({ 
    	"searching": false ,
    	responsive: true 	
    });

});
</script>

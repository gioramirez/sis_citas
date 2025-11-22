<?php 

require_once("../../../clases/class_usuario.php");

$conexion = new Usuario();

$salida = '';

$resultado = $conexion->mostrarUsuarios();


$salida .= '		

		<table id="tbl_usuario" class="table table-striped table-bordered rounded" style="width:100%">
        <thead>
            <tr>
               
               	<th>ID</th>
                <th>Usuario</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Correo Electrónico</th>              
                <th>Acciones</th>

            </tr>
        </thead>

        <tbody>


	';    

        foreach ($resultado as $fila) {
    
            $salida.='
    
                <tr>
                    <td>'.$fila["id_usuario"].'</td>
                    <td>'.$fila["usuario"].'</td>
                    <td>'.$fila["nombre"].'</td>
                    <td>'.$fila["apellido"].'</td>                   
                    <td>'.$fila["correo"].'</td>
                    <td>
                    <div class="dropdown">
                        <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Acciones
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenu">                                                   
                            <button type="button" class="dropdown-item" data-toggle="modal" data-target="#modalEditarUsuario" onclick="obtenerDatosUsuario(\''.$fila["token_id"].'\')" >Editar Información</button>
                            <button type="button" class="dropdown-item" data-toggle="modal" data-target="#modalEditarContraseña" onclick="obtenerDatosUsuario(\''.$fila["token_id"].'\')" >Editar Contraseña</button>
                            <button type="button" class="dropdown-item" onclick="alertEliminarUsuario(\''.$fila["token_id"].'\')">Eliminar</button>
                        </div>
                    </div>
                    
                    </td>																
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
    $('#tbl_usuario').DataTable({ 
    	//"searching": false ,       
    	responsive: true 	
    });

});
</script>

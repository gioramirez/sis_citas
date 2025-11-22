
//función para mostrar la configuración
function mostrarConfiguracion(){

	$.ajax({
			url:"php/configuracion/mostrar_configuracion.php",
			method:"POST",
			success:function(res)
			{	
					
				datos = jQuery.parseJSON(res);
				
				$('.lbl_semana').val(datos['semana']);
				$('.lbl_intervalo').val(datos['intervalo']);				
				$('.lbl_inicio').val(datos['hora_inicio']);
				$('.lbl_fin').val(datos['hora_fin']);


						
			}
	});
}

//función para editar la configuración 
function editarConfiguracion(datos){

	$.ajax({
			url:"php/configuracion/editar_configuracion.php",
			method:"post",
			data: datos,
			success:function(data)
			{
				if(data == 1){
					alertConfiguracionCambiada();
					mostrarConfiguracion();	
					
				}else{
					alertError();
				}	

			}
	});
}

//función para mostrar los datos del administrador
function mostrarDatosAdmin(){

	$.ajax({
			url:"php/configuracion/mostrar_datos_admin.php",
			method:"POST",
			success:function(res)
			{	
				console.log(res);		
				datos = jQuery.parseJSON(res);
				$('.lbl_token_id').val(datos['token_id']);
				$('#lbl_usuario').val(datos['usuario']);
				
			}
	});
}

//función para editar la contraseña del administrador
function editarContraseña(datos){
	
	$.ajax({
			url:"php/configuracion/editar_contraseña.php",
			method:"post",
			data: datos,
			success:function(data)
			{
				if(data == 1){
					alertContraseñaCambiada();
					mostrarDatosAdmin();	
					
				}else{
					alertError();
				}		

			}
	});
}

//alert  

//muestra un alert mencionando que la configuración se cambió con exito
function alertConfiguracionCambiada(){
    swal("Correcto", "La configuración se ha cambiado correctamente!", {
        icon : "success",
        buttons: {        			
            confirm: {
                className : 'btn btn-success'
            }
        },
    });
}

//muestra un alert mencionando que la contraseña se cambió con exito
function alertContraseñaCambiada(){
    swal("Correcto", "Su contraseña se ha cambiado correctamente!", {
        icon : "success",
        buttons: {        			
            confirm: {
                className : 'btn btn-success'
            }
        },
    });
}

//muestra un alert mencionando que hay un error
function alertError(){
    swal("Error", "Ha ocurrido un error, intente nuevamente", {
        icon : "error",
        buttons: {        			
            confirm: {
                className : 'btn btn-success'
            }
        },
    });
}

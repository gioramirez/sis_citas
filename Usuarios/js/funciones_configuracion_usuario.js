
//función para editar la contraseña del usuario
function editarContraseña(datos){

	$.ajax({
			url:"php/configuracion/editar_contraseña.php",
			method:"post",
			data: datos,
			success:function(data)
			{
                console.log(data);
				
				if(data == 1){
					alertContraseñaCambiada();
					mostrarUsuarioConfiguracion();	
					document.getElementById("frm_editar_contraseña").reset();
					
				}else{
					alertError();
				}		

			}
	});
}


//función para editar los datos del usuario
function editarInformacion(datos){

	$.ajax({
			url:"php/configuracion/editar_informacion.php",
			method:"post",
			data: datos,
			success:function(data)
			{
                console.log(data);
				
				if(data == 1){
					alertInformacionCambiada();
					mostrarUsuarioConfiguracion();
					document.getElementById("frm_editar_informacion").reset();	
					
				}else if(data == 2){
					alertCorreoError();
				}else{
					alertError();
				}		

			}
	});
}

//función para obtener los datos del usuario
function mostrarUsuarioConfiguracion(){

	//cadena="id=" + id;

	$.ajax({
			url:"php/configuracion/mostrar_configuracion.php",
			method:"POST",
			//data: cadena,
			success:function(res)
			{	
					
				datos = jQuery.parseJSON(res);

				$('.lbl_token_id').val(datos['token_id']);
				$('.lbl_nombre').val(datos['nombre']);
				$('.lbl_apellido').val(datos['apellido']);				
				$('.lbl_usuario').val(datos['usuario']);
				$('.lbl_correo').val(datos['correo']);
				
				

						
			}
	});
}


//alerts 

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


//muestra un alert mencionando que la información se cambió con exito
function alertInformacionCambiada(){
    swal("Correcto", "Si información se ha cambiado correctamente!", {
        icon : "success",
        buttons: {        			
            confirm: {
                className : 'btn btn-success'
            }
        },
    });
}


//muestra un alert mencionando que el correo ya existe
function alertCorreoError(){
    swal("Error", "El Correo ya existe, Intente nuevamente con otro correo", {
        icon : "error",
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




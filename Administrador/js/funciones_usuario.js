//función para mostrar usuarios
function mostrarUsuarios() {
	$.ajax({
			url:"php/usuario/mostrar_usuario.php",								
			success:function(data){			
			$('#resultado').html(data);						

			}
	});
}

//función para comprobar si el nombre de usuario ya existe
function comprobarUsuarioDisponible(datos){
    $.ajax({
        type: "POST",
        url: "php/usuario/comprobar_usuario_disponible.php",
        data: datos,
        success: function(data) {
            $('#resultado_usuario').fadeIn(2000).html(data);
            
        }
    });    
}

//función para insertar usuario
function insertarUsuarios(datos){

    $.ajax({
        url:"php/usuario/insertar_usuario.php",
        method:"post",
        data: datos,
        success:function(data)
        {
        console.log(data);				
            if(data==1){					
                $('#resultado').html(data);	
				alertUsuarioAgregado();			
				mostrarUsuarios();
                document.getElementById("frm_registro_usuarios").reset();
            }else if(data== 2){
                alertUsuarioError();
            
            }else if(data== 3){
                alertCorreoError();
            }else{
                alertError();
            }										

        }
    });

}

//función para obtener los datos del usuario y mostrarlo en ventana modal
function obtenerDatosUsuario(token_id){

	cadena="id=" + token_id;

	$.ajax({
			url:"php/usuario/obtener_datos_usuario.php",
			method:"post",
			data: cadena,
			success:function(data)
			{          
                console.log(data);     
                datos = jQuery.parseJSON(data);				
				
                $('.token_id').val(datos['token_id']);      
                $('#correo').val(datos['correo']);               
               

			}
	});
}

//función para editar usuario
function editarUsuario(datos){

    $.ajax({
        url:"php/usuario/editar_usuario.php",
        method:"post",
        data: datos,
        success:function(data)
        {
        console.log(data);				
            if(data==1){					
                $('#resultado').html(data);		
				alertUsuarioEditado();		
				mostrarUsuarios();
            }else if(data == 2){
                alertCorreoError();
            }
            else{
                alertError();
            }										

        }
    });

}

//función para editar contraseña del usuario
function editarContraseñaUsuario(datos){

    $.ajax({
        url:"php/usuario/editar_contraseña_usuario.php",
        method:"post",
        data: datos,
        success:function(data)
        {
        console.log(data);				
            if(data==1){					
                $('#resultado').html(data);		
				alertContraseñaEditada();		
				mostrarUsuarios();
            }else{
                alertError();
            }										

        }
    });

}

//función para eliminar usuario
function eliminarUsuario(id){

	cadena="id=" + id;

	$.ajax({
			url:"php/usuario/eliminar_usuario.php",
			method:"post",
			data: cadena,
			success:function(data)
			{
                console.log(data);

				if(data == 1){
				$('#resultado').html(data);				
				mostrarUsuarios();
				}else{
				 alertError();
				}

			}
	});
}


//alerts 

//muestra un alert mencionando que el usuario se agregó con exito
function alertUsuarioAgregado(){
    swal("Correcto", "Usuario registrado correctamente!", {
        icon : "success",
        buttons: {        			
            confirm: {
                className : 'btn btn-success'
            }
        },
    });
}

//muestra un alert mencionando que el usuario se editó con exito
function alertUsuarioEditado(){
    swal("Correcto", "Usuario editado correctamente!", {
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

//muestra un alert mencionando que el nombre de usuario ya existe
function alertUsuarioError(){
    swal("Error", "EL nombre de usuario ya existe, intente nuevamente", {
        icon : "error",
        buttons: {        			
            confirm: {
                className : 'btn btn-success'
            }
        },
    });
}


//muestra un alert mencionando que el usuario se editó con exito
function alertContraseñaEditada(){
    swal("Correcto", "Contraseña editada correctamente!", {
        icon : "success",
        buttons: {        			
            confirm: {
                className : 'btn btn-success'
            }
        },
    });
}


//muestra un alert mencionando que el usuario se eliminó con exito
function alertEliminarUsuario(id){
    swal({
        title: 'ESTÁ SEGURO?',
        text: "Desea eliminar este usuario?",
        type: 'warning',
        buttons:{
            cancel: {
                visible: true,
                text : 'Cancelar!',
                className: 'btn btn-danger'
            },        			
            confirm: {
                text : 'Borrar!',
                className : 'btn btn-success'
            }
        }
    }).then((willDelete) => {
        if (willDelete) {
            swal("El Usuario se ha eliminado", {
                icon: "success",
                buttons : {
                    confirm : {
                        className: 'btn btn-success'
                    }
                }
            });
            eliminarUsuario(id);
        }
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
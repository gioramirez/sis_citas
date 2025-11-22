function insertarUsuarios(datos){

    $.ajax({
        url:"php/registro/insertar_registro.php",
        method:"post",
        data: datos,
        success:function(data)
        {
        console.log(data);	

            if(data==1){					
                alertUsuarioAgregado();
                document.getElementById("frm_registro_usuario").reset();
            }else if(data== 3){
               alertCorreoError();
            }									

        }
    });


}

function comprobarUsuarioDisponible(datos){
    $.ajax({
        type: "POST",
        url: "php/registro/comprobar_usuario_disponible.php",
        data: datos,
        success: function(data) {
            $('#resultado').fadeIn(2000).html(data);
            
        }
    });    
}


//función para enviar correo con el link para cambiar la contraseña
function enviarCorreo(datos){
    $.ajax({
        type: "POST",
        url: "php/recuperar_contraseña/enviar_correo.php",
        data: datos,
        success: function(data) {
            console.log(data);
            if(data == 0){
                alertCorreoNoExistente();
            }else{
                alertCorreoEnviado();                
            }
            
        }
    });    
}

function actualizarContraseña(datos){
    $.ajax({
        type: "POST",
        url: "php/recuperar_contraseña/act_contraseña.php",
        data: datos,
        success: function(data) {
           console.log(data);
            if(data == 1){
                alertContraseñaEditada();
                window.location.href = "index.php";
            }else if(data == 0){
                alertErrorContraseña();
            }
        }
    });    
}

//alerts

function alertUsuarioAgregado(){
    swal("Correcto", "Cuenta creada Correctamente!", {
        icon : "success",
        buttons: {        			
            confirm: {
                className : 'btn btn-success'
            }
        },
    });
}

function alertUsuarioError(){
    swal("Error", "El Usuario ya existe, Intente nuevamente con otro usuario", {
        icon : "error",
        buttons: {        			
            confirm: {
                className : 'btn btn-success'
            }
        },
    });
}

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

function alertCorreoEnviado(){
    swal("success", "Se ha enviado un correo con un link para cambiar su contraseña", {
        icon : "success",
    });
}


function alertCorreoNoExistente(){
    swal("error", "El correo no existe, Intente nuevamente", {
        icon : "error",
        buttons: {        			
            confirm: {
                className : 'btn btn-success'
            }
        },
    });
}

function alertContraseñaEditada(){
    swal("Correcto", "Su contraseña se ha actualizado correctamente!", {
        icon : "success",
        buttons: {        			
            confirm: {
                className : 'btn btn-success'
            }
        },
    });
}


function alertErrorContraseña(){
    swal("error", "No se puede cambiar su contraseña, Intente nuevamente", {
        icon : "error",
        buttons: {        			
            confirm: {
                className : 'btn btn-success'
            }
        },
    });
}

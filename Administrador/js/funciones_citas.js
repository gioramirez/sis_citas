
//función para obtener y  mostrar la fecha habilitada para insertar citas
function obtenerDatosFecha(){

	$.ajax({
			url:"php/citas/obtener_datos_fecha.php",
			method:"POST",
			//data: cadena,
			success:function(res)
			{	
					
				datos = jQuery.parseJSON(res);
				
                $('#lbl_hab_fecha').text(datos['hab_fecha']);

				var fecha = datos['hab_fecha']; 
                var sem = datos['semana'];               
				fechasHabilitadas(fecha,sem);
               
						
			}
	});
}

//función para editar la fecha habilitada para insertar citas
function editarFecha(datos){

	$.ajax({
			url:"php/citas/editar_fecha.php",
			method:"post",
			data: datos,
			success:function(data)
			{
                console.log(data);
				
				if(data == 1){
					alertFechaCambiada();
					obtenerDatosFecha();
                    document.getElementById("frm_habilitar_citas").reset();
					
				}		

			}
	});
}

//función para mostrar el calendario con la fecha minima actual
function Calendario(){
    $(".calendario").flatpickr({

        locale: {

            weekdays: {
                shorthand: ['Dom', 'Lun', 'Mar', 'Mie', 'Jue', 'Vie', 'Sab'],
                longhand: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
            },
            months: {
                shorthand: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Оct', 'Nov', 'Dic'],
                longhand: ['Enero', 'Febrero', 'Мarzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
            },
        },
        dateFormat: "d-m-Y",
        minDate: "today",  

    });
}

//función que muestra el calendario completo
function calendarioCompleto(){
    $(".calendario_completo").flatpickr({

        locale: {

            weekdays: {
                shorthand: ['Dom', 'Lun', 'Mar', 'Mie', 'Jue', 'Vie', 'Sab'],
                longhand: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
            },
            months: {
                shorthand: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Оct', 'Nov', 'Dic'],
                longhand: ['Enero', 'Febrero', 'Мarzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
            },
        },
        dateFormat: "d-m-Y",         

    });
}

//función para mostrar el calendario hasta la fecha habilitada y limiitando los dias de la semana
function fechasHabilitadas(fecha,sem){

	$(".fechas_habilitadas").flatpickr({

        locale: {

            weekdays: {
                shorthand: ['Dom', 'Lun', 'Mar', 'Mie', 'Jue', 'Vie', 'Sab'],
                longhand: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
            },
            months: {
                shorthand: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Оct', 'Nov', 'Dic'],
                longhand: ['Enero', 'Febrero', 'Мarzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
            },
        },
        dateFormat: "d-m-Y",
        minDate: "today",
        maxDate: fecha,


        "disable": [            
            function(date) {

                if(sem == '5 Dias'){
                    return (date.getDay() === 0 || date.getDay() === 6);
                }
                else if(sem == '6 Dias'){
                    return (date.getDay() === 0);
                }

                // return true to disable
                

            }
            
        ],

        

    });
}

//función para mostrar en modal los usuarios disponibles para insertar citas
function mostrarUsuariosDisponibles(){
	$.ajax({
		url:"php/citas/mostrar_usuarios_disponibles.php",
		method:"POST",
		//data: cadena,
		success:function(res)
		{	
		
			$('#usuarios').html(res);	
					
		}
});
	
}

//función para mostrar las horas disponibles según la fecha seleccionada
function mostrarHorasDisponibles(){
    $.ajax({
        type:"POST",
        url:"php/citas/mostrar_horas_disponibles.php",
        data:"fecha=" + $('.sfecha').val(),
        success:function(data){         
             $('#hora').html(data);        
        }
    });
}

//función para mostrar las horas disponibles para editarla
function mostrarHorasDisponiblesEditar(){
    $.ajax({
        type:"POST",
        url:"php/citas/mostrar_horas_disponibles.php",
        data:"fecha=" + $('#sfecha_editar').val(),
        success:function(data){         
             $('#hora_editar').html(data);        
        }
    });
}

//función para mostrar el total de citas pendientes y confirmadas con la fecha actual
function conteoCitas(){
    $.ajax({
        type:"POST",
        url:"php/citas/conteo_citas.php",      
        success:function(data){
            
            $('#conteo_citas').html(data);
        }
    });
}

//función para mostrar las citas
function mostrarCitas() {
	$.ajax({
			url:"php/citas/mostrar_citas.php",								
			success:function(data){			
			$('#resultado_citas').html(data);	       
            
			}
	});
}

//función para buscar citas segun fecha o numero de ticket
function buscarCitas(datos){

	$.ajax({
			url:"php/citas/mostrar_citas.php",
			method:"post",
			data: datos,
            beforeSend:function(){              
                $('.cargando_citas').show();
                
              },
			success:function(data)
			{    
                setTimeout(function() {
                    $('#resultado_citas').html(data);	
                    $('.cargando_citas').hide();
                  }, 1000);      	
			
			}
	});
}


//función para insertar citas
function insertarCitas(datos){

    $.ajax({
        url:"php/citas/insertar_citas.php",
        method:"post",
        data: datos,
        success:function(data)
        {
        console.log(data);

            if(data==1){	
                document.getElementById("frm_agregar_citas").reset();
                $("#hora").empty();
                mostrarUsuariosDisponibles();
                alertCitaAgregada();				
                mostrarCitas();
                conteoCitas();                
            }else if(data== 2){
                alertHoraExistente();
            }
            else if(data ==3){
                alertCitaExistente();
            }else{
                alertError();
            }										

        }
    });

}


//función que obtiene el id en un modal para editar la cita y estado
function obtenerDatosCita(token_id){

	cadena="id=" + token_id;

	$.ajax({
			url:"php/citas/obtener_datos_cita.php",
			method:"post",
			data: cadena,
			success:function(data)
			{
                
                datos = jQuery.parseJSON(data);				
				
                $('.token_id').val(datos['token_id_cita']); 
                $('#estado').val(datos['estado']);
                


			}
	});
}

//función para editar citas
function editarCitas(datos){

    $.ajax({
        url:"php/citas/editar_citas.php",
        method:"post",
        data: datos,
        success:function(data)
        {
        console.log(data);				
            if(data==1){	
                alertCitaEditada();				
                mostrarCitas();
                conteoCitas();
                document.getElementById("frm_editar_citas").reset();
                $("#hora_editar").empty();
            }else if(data== 2){
                alertHoraExistente();
            }else{
                alertError();
            }											

        }
    });

}

//función para eliminar la cita
function eliminarCitas(id){

	cadena="id=" + id;

	$.ajax({
			url:"php/citas/eliminar_citas.php",
			method:"post",
			data: cadena,
			success:function(data)
			{
                if(data ==1){
                    mostrarCitas();
                }else{
                    alertError();
                }
                
			}
	});
}



//función para actualizar el estado de la cita
function actualizarEstado(datos){

    $.ajax({
        url:"php/citas/actualizar_estado.php",
        method:"post",
        data: datos,
        success:function(data)
        {
        console.log(data);				
            if(data==1){
                alertCitaEstado();				
                mostrarCitas();
                conteoCitas();
            }else{
               alertError();
            }										

        }
    });

}


//alerts 

//muestra un alert mencionando el cambio del estado de la cita fue correcto
function alertCitaEstado(){
    swal("Correcto", "La acción se realizó correctamente!", {
        icon : "success",
        buttons: {        			
            confirm: {
                className : 'btn btn-success'
            }
        },
    });
}

//muestra un alert mencionando que la fecha fue cambiada fue correcto
function alertFechaCambiada(){
    swal("Correcto", "El cambio de fecha se realizó correctamente!", {
        icon : "success",
        buttons: {        			
            confirm: {
                className : 'btn btn-success'
            }
        },
    });
}

//muestra un alert mencionando que la cita se insertó correctamente
function alertCitaAgregada(){
    swal("Correcto", "La cita se ha registrado correctamente!", {
        icon : "success",
        buttons: {        			
            confirm: {
                className : 'btn btn-success'
            }
        },
    });
}

//muestra un alert mencionando quela cita se editó correctamente
function alertCitaEditada(){
    swal("Correcto", "La cita se ha cambiado correctamente!", {
        icon : "success",
        buttons: {        			
            confirm: {
                className : 'btn btn-success'
            }
        },
    });
}

//muestra un alert mencionadno si desea eliminar la cita
function alertEliminarCita(id){
    swal({
        title: 'ESTÁ SEGURO?',
        text: "Desea eliminar esta cita?",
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
            swal("La Cita se ha eliminado", {
                icon: "success",
                buttons : {
                    confirm : {
                        className: 'btn btn-success'
                    }
                }
            });
            eliminarCitas(id);
            mostrarCitasPendientes();
        }
    });
}

//muestra un alert mencionando que ya hay una cita registrada con el mismo usuario
function alertCitaExistente(){
    swal("Error", "Ya registró una cita!", {
        icon : "error",
        buttons: {        			
            confirm: {
                className : 'btn btn-danger'
            }
        },
    });
}

//muestra un alert mencionando que ya hay una cita con la misma hora
function alertHoraExistente(){
    swal("Error", "Ya hay una cita registrada con la misma hora, Intente nuevamente!", {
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
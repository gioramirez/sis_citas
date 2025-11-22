//función para obtener y  mostrar la fecha habilitada para insertar citas
function mostrarFecha(){

	$.ajax({
			url:"php/citas/mostrar_fecha.php",
			method:"POST",
			//data: cadena,
			success:function(res)
			{	
					
				datos = jQuery.parseJSON(res);
				
				$('.lbl_hab_fecha').val(datos['hab_fecha']);

				var fecha = datos['hab_fecha']; 
                var sem = datos['semana'];               
				fechasHabilitadas(fecha,sem);
               
						
			}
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

//función para mostrar las horas disponibles según la fecha seleccionada
function mostrarHorasDisponibles(){
    $.ajax({
        type:"POST",
        url:"php/citas/mostrar_horas_disponibles.php",
        data:"fecha=" + $('#sfecha').val(),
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


//función para mostrar el detalle de la cita realizada
function detalleCitas() {
	$.ajax({
			url:"php/citas/detalle_citas.php",								
			success:function(data){			
			$('#resultado').html(data);        	               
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
                alertCitaAgregada();					
                detalleCitas();  
                document.getElementById("frm_agregar_citas").reset(); 
                $("#hora").empty();            
                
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


//función que muestra los datos en un modal para editar la cita
function obtenerDatosCita(token_id){

	cadena="id=" + token_id;

	$.ajax({
			url:"php/citas/obtener_datos_cita.php",
			method:"post",
			data: cadena,
			success:function(data)
			{
                
                datos = jQuery.parseJSON(data);				
				
                $('#token_id').val(datos['token_id_cita']);
                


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
                detalleCitas();                
                document.getElementById("frm_editar_citas").reset();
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
                    detalleCitas();
                }else{
                    alertError();
                }
                
			}
	});
}

//función para mostrar el historial de citas confirmadas
function historialCitas() {
	$.ajax({
			url:"php/citas/historial_citas.php",								
			success:function(data){			
			$('#resultado').html(data);	       
            
			}
	});
}



//alerts 

//muestra un alert mencionando que la cita se insertó correctamente
function alertCitaAgregada(){
    swal("Correcto", "Su cita se ha registrado correctamente!", {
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

////muestra un alert mencionando que ya hay una cita registrada con el mismo usuario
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
            $("#btn_agregar_citas").attr("disabled", false);
            $("#sfecha").attr("disabled", false);
            $("#hora").attr("disabled", false);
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
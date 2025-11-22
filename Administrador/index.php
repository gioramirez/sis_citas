<?php
session_start();
$usuario = $_SESSION["usuario"];
$title = "Administrar Citas | Administrador";
require_once("vistas/vista_superior.php");
require_once("../clases/class_login.php");

$conexion = new Login();

?>

<!-- INICIO del contenido principal -->

<div class="panel-header" style="background-color: #24A875;">
	<div class="page-inner py-5">
		<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
			<div>
				<h2 class="text-white pb-2 fw-bold">Administrar Citas</h2>

			</div>
			<div class="ml-md-auto py-2 py-md-0">
				<button type="button" class="btn btn-white btn-border btn-round mr-2" data-toggle="modal" data-target="#modalAgregarCitas">Crear Cita</button>
			</div>
		</div>
	</div>
</div>

<div class="page-inner mt--5">
	<div class="row mt--2">
		<div class="col-md-6">
			<div class="card">
				<div class="card-body">
					<div class="card-title font-weight-bold">Habilitar Citas</div><br>
					<label>HABILITAR CITAS HASTA:</label>	
					<h3 id="lbl_hab_fecha" class="fw-bold"></h3>				
				</div>
				<div class="card-footer">
					<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalHabilitarCitas">Cambiar</button>
				</div>				
			</div>
		</div>
		<div class="col-md-6">
			<div class="card full-height">
				<div class="card-body">
					<div class="card-title font-weight-bold">Total de Citas para Hoy</div>
					<div id="conteo_citas">
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="card">
		<div class="card-header">
			<h3 class="card-title font-weight-bold">Administrar Citas</h3>
		</div>
		<div class="card-body">
			<form method="post" id="frm_buscar_citas">
				<div class="form row mb-4">
					<div class="form-group col-12 col-md-4">
						<label>Buscar por Fecha:</label>
						<input type="text" name="fecha" class="calendario_completo form-control" placeholder="Seleccione una fecha">
					</div>
					<div class="form-group col-12 col-md-4">
						<label>Buscar por Ticket:</label>
						<input type="text" name="ticket" class="form-control" placeholder="Ingrese el Ticket">
					</div>

					<div class="form-group col-12 col-md-4">
						<label for="estado">Buscar por Estado:</label>
						<select name="estado" class="form-control">
							<option>Buscar</option>
							<option value="Pendiente">Pendiente</option>
							<option value="Confirmado">Confirmado</option>
							<option value="Cancelado">Cancelado</option>
						</select>
					</div>

					<div class="form-group col-6 col-md-4 mt-4">
						<button type="button" id="btn_buscar_confirmadas" class="btn btn-primary">Buscar</button>
						<button type="reset" class="btn btn-dark" onclick="mostrarCitas();">Limpiar</button>
					</div>
				</div>
			</form>

			<div class="cargando_citas mt-2 text-center">
				<img src="../assets/img/load.gif">
			</div>

			<div id="resultado_citas">
			</div>
		</div>
	</div>


</div>


<!-- FIN de contenido principal -->

<?php
require_once("vistas/vista_inferior.php");
?>

<!-- Modal para habilitar citas -->
<div class="modal fade" id="modalHabilitarCitas" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="staticBackdropLabel">Cambiar Fecha</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<form method="post" id="frm_habilitar_citas">				
					<label>Habilitar Citas hasta:</label>
					<input type="text" name="fecha" id="fechas" class=" calendario form-control" placeholder="Seleccione una fecha" required>
				</form>

			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-dark" data-dismiss="modal">Cerrar</button>
				<button type="button" id="btn_habilitar_citas" class="btn btn-primary">Cambiar</button>
			</div>
		</div>
	</div>
</div>

<!-- Modal para Agregar citas -->
<div class="modal fade" id="modalAgregarCitas" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="staticBackdropLabel">Agregar Cita</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<form method="post" id="frm_agregar_citas">								
					<div class="form-group">
						<label>Seleccione una Fecha:</label>
						<input type="text" name="fecha" class="fechas_habilitadas sfecha form-control" required>
					</div>
					<div class="form-group">
						<label>Seleccione la hora:</label>
						<select name="hora" id="hora" class="form-control" required>
						</select>
					</div>
					<div class="form-group">
						<label>Seleccione un Usuario:</label>
						<select name="usuario" id="usuarios" class="form-control" required>
						</select>
					</div>
				</form>

			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-dark" data-dismiss="modal">Cerrar</button>
				<button type="button" id="btn_agregar_citas" class="btn btn-primary">Agregar</button>
			</div>
		</div>
	</div>
</div>

<!-- Modal para Editar citas -->
<div class="modal fade" id="modalEditarCita" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="staticBackdropLabel">Editar Cita</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<form method="post" id="frm_editar_citas">
				<input type="hidden" name="id" class="token_id">
						
					<div class="form-group">
						<label>Fecha:</label>
						<input type="text" name="fecha" id="sfecha_editar" class="fechas_habilitadas form-control" placeholder="Seleccione una fecha" required>
					</div>
					<div class="form-group">
						<label>Hora:</label>
						<select name="hora" id="hora_editar" class="hora form-control" required>
						</select>
					</div>
				</form>

			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-dark" data-dismiss="modal">Cerrar</button>
				<button type="button" id="btn_editar_citas" class="btn btn-primary">Editar</button>
			</div>
		</div>
	</div>
</div>



<!-- Modal para estado citas -->
<div class="modal fade" id="modalEstado" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="staticBackdropLabel">Cambiar Estado</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<form method="post" id="frm_estado_citas">
					<input type="hidden" name="id" class="token_id">
					<label>Estado de Cita:</label>
					<select name="estado" class="form-control" id="estado">						
						<option value="Confirmado">Confirmado</option>
						<option value="Pendiente">Pendiente</option>
						<option value="Cancelado">Cancelado</option>
					</select>
				</form>

			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-dark" data-dismiss="modal">Cerrar</button>
				<button type="button" id="btn_estado_citas" class="btn btn-primary" data-dismiss="modal">Aceptar</button>
			</div>
		</div>
	</div>
</div>



<script>
	$(document).ready(function() {
		conteoCitas();
		mostrarCitas();
		obtenerDatosFecha();
		Calendario();
		calendarioCompleto();
		fechasHabilitadas();
		mostrarUsuariosDisponibles();

		$('#btn_buscar_confirmadas').click(function() {

			var datos = $("#frm_buscar_citas").serialize();

			buscarCitas(datos);

			console.log(datos);



		});


		$('#btn_agregar_citas').click(function() {

			if ($("#frm_agregar_citas").valid()) {

				var datos = $("#frm_agregar_citas").serialize();

				insertarCitas(datos);

				$('#modalAgregarCitas').modal('toggle');

			}

		});

		$('#btn_editar_citas').click(function() {

			if ($("#frm_editar_citas").valid()) {

				var datos = $("#frm_editar_citas").serialize();

				editarCitas(datos);

				$('#modalEditarCita').modal('toggle');

			}

		});


		$('#btn_habilitar_citas').click(function() {

			if ($("#frm_habilitar_citas").valid()) {
				var datos = $("#frm_habilitar_citas").serialize();

				editarFecha(datos);

				$('#modalHabilitarCitas').modal('toggle');
			}


		});

		$('#btn_estado_citas').click(function() {

			var datos = $("#frm_estado_citas").serialize();

			actualizarEstado(datos);


		});


		$('.sfecha').change(function() {
			mostrarHorasDisponibles();
		});

		$('#sfecha_editar').change(function() {
			mostrarHorasDisponiblesEditar();
		});

		$('#usuarios').select2({
			language: "es",
			theme: "bootstrap4"
		});


	});
</script>

<style type="text/css">
	.cargando_citas {
		display: none;
	}
</style>
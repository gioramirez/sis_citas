<?php
session_start();
$usuario = $_SESSION["usuario"];
$title = "Citas | Usuario";

require_once("vistas/vista_superior.php");
?>

<!-- INICIO del contenido principal -->

<div class="panel-header" style="background-color: #24A875;">
	<div class="page-inner py-5">
		<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
			<div>
				<h2 class="text-white pb-2 fw-bold">Citas</h2>

			</div>
		</div>
	</div>
</div>

<div class="page-inner mt--5">
	<div class="row mt--2">
		<div class="col-md-6">
			<div class="card">
				<div class="card-body">
					<div class="card-title">Registro de Cita</div><br>
					<form method="post" id="frm_agregar_citas">
						<div class="form-group">
							<label>Fecha:</label>
							<input type="text" name="fecha" id="sfecha" class="fechas_habilitadas form-control" placeholder="Seleccione una fecha" required>
						</div>
						<div class="form-group">
							<label>Hora:</label>
							<select name="hora" id="hora" class="form-control" required>
							</select>
						</div>
					</form>
				</div>
				<div class="card-footer">
					<button type="button" id="btn_agregar_citas" class="btn btn-primary">Registrar</button>
				</div>
			</div>
		</div>
		<div class="col-md-6">
			<div class="card full-height">
				<div class="card-body">
					<div class="card-title">Detalle de Cita</div>
					<div id="resultado">
					</div>
				</div>
			</div>
		</div>
	</div>

	<h5>Importante</h5>
	<ul>
		<li><b>Debe presentarse a la cita el dia registrado</b></li>
		<li><b> De no presentarse, la cita será cancelada</b></li>
	</ul>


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
					<input type="hidden" name="id" id="token_id">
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





<!-- FIN de contenido principal -->

<?php
require_once("vistas/vista_inferior.php");
?>

<script>
	$(document).ready(function() {
		detalleCitas();
		fechasHabilitadas();
		mostrarFecha();

		$('#btn_agregar_citas').click(function() {

			if ($("#frm_agregar_citas").valid()) {

				var datos = $("#frm_agregar_citas").serialize();

				insertarCitas(datos);

			}

		});

		$('#btn_editar_citas').click(function() {

			if ($("#frm_editar_citas").valid()) {

				var datos = $("#frm_editar_citas").serialize();

				editarCitas(datos);

				$('#modalEditarCita').modal('toggle');

			}

		});

		$('#sfecha').change(function() {
			mostrarHorasDisponibles();
		});

		$('#sfecha_editar').change(function() {
			mostrarHorasDisponiblesEditar();
		});

	});
</script>
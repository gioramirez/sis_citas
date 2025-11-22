<?php
session_start();
$usuario = $_SESSION["usuario"];
$title = "Configuración | Administrador";
require_once("vistas/vista_superior.php");
?>

<!-- INICIO del contenido principal -->


<div class="panel-header" style="background-color: #24A875;">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Configuración</h2>
            </div>
        </div>
    </div>
</div>

<div class="page-inner mt--5">
    <div class="card">
        <div class="card-header">
            <b>Configuración de Citas</b>
        </div>
        <div class="card-body">
            <label>Generar Cita Cada:</label>
            <div class="input-group mb-3">
                <input type="text" class="form-control lbl_semana font-weight-bold" readonly />
            </div>

            <label>Intervalo de Minutos:</label>
            <div class="input-group mb-3">
                <input type="text" class="form-control lbl_intervalo font-weight-bold" readonly />
            </div>

            <label>Hora Inicial:</label>
            <div class="input-group mb-3">
                <input type="text" class="form-control lbl_inicio font-weight-bold" readonly />
            </div>

            <label>Hora Final:</label>
            <div class="input-group mb-3">
                <input type="text" class="form-control lbl_fin font-weight-bold" readonly /><br>
            </div>

            <button class="btn btn-primary" data-toggle="modal" data-target="#modalEditarConfiguracion">Cambiar Configuración</button>

        </div>
    </div>


    <div class="card">
        <div class="card-header">
            Cuenta
        </div>
        <div class="card-body">
            <label>Nombre de Usuario</label>
            <input type="text" class="form-control font-weight-bold" id="lbl_usuario" readonly /><br>

            <button class="btn btn-primary" data-toggle="modal" data-target="#modalEditarContraseña">Cambiar Contraseña</button>

        </div>
    </div>

</div>



<!-- FIN de contenido principal -->

<?php
require_once("vistas/vista_inferior.php");
?>

<!-- Modal para editar configuracion -->
<div class="modal fade" id="modalEditarConfiguracion" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Cambiar Semana</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_editar_configuracion">
                    <label>Generar Cita Cada:</label>
                    <select name="semana" class="form-control lbl_semana" required>
                        <option value="5 Dias">5 Días</option>
                        <option value="6 Dias">6 Días</option>
                        <option value="7 Dias">7 Días</option>
                    </select>

                    <label>Generar Intevalo Cada:</label>
                    <select name="intervalo" class="form-control lbl_intervalo" required>
                        <option value="10">10 Minutos</option>
                        <option value="15">15 Minutos</option>
                        <option value="20">20 Minutos</option>
                    </select>

                    <label>Hora Inicio:</label>
                    <input type="time" list="times" name="inicio" min="07:00" max="18:00" class="form-control lbl_inicio" required>

                    <label>Hora Fin:</label>
                    <input type="time" list="times" name="fin" min="07:00" max="18:00" class="form-control lbl_fin" required>

                </form>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-dark" data-dismiss="modal">Cerrar</button>
                <button type="button" id="btn_editar_configuracion" class="btn btn-primary">Editar</button>
            </div>
        </div>
    </div>
</div>






<datalist id="times">
    <option value="01:00:00">
    <option value="02:00:00">
    <option value="03:00:00">
    <option value="04:00:00">
    <option value="05:00:00">
    <option value="06:00:00">
    <option value="07:00:00">
    <option value="08:00:00">
    <option value="09:00:00">
    <option value="10:00:00">
    <option value="11:00:00">
    <option value="12:00:00">
    <option value="13:00:00">
    <option value="14:00:00">
    <option value="15:00:00">
    <option value="16:00:00">
    <option value="17:00:00">
    <option value="18:00:00">
    <option value="19:00:00">
    <option value="20:00:00">
    <option value="21:00:00">
    <option value="22:00:00">
    <option value="23:00:00">
    <option value="00:00:00">
</datalist>



<!-- Modal para editar contraseña -->
<div class="modal fade" id="modalEditarContraseña" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Cambiar Contraseña</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_editar_contraseña">
                    <input type="hidden" name="id" class="form-control lbl_token_id" />
                    <div class="form-group mb-4">
                        <label>Ingrese la nueva contraseña</label>
                        <input type="password" name="pass" class="form-control" required />
                    </div>
                </form>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-dark" data-dismiss="modal">Cerrar</button>
                <button type="button" id="btn_editar_contraseña" class="btn btn-primary">Editar</button>
            </div>
        </div>
    </div>
</div>


<script type="text/javascript">

    mostrarConfiguracion();
    mostrarDatosAdmin();

    $(document).ready(function() {

        $('#btn_editar_configuracion').click(function() {

            if ($("#frm_editar_configuracion").valid()) {
                var datos = $("#frm_editar_configuracion").serialize();
                editarConfiguracion(datos);
                $('#modalEditarConfiguracion').modal('toggle');

            }

        });


        $('#btn_editar_contraseña').click(function() {

            if ($("#frm_editar_contraseña").valid()) {

                var datos = $("#frm_editar_contraseña").serialize();
                editarContraseña(datos);
                $('#modalEditarContraseña').modal('toggle');

            }




        });


    });
</script>
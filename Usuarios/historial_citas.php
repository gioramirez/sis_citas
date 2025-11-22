<?php
session_start();
$usuario = $_SESSION["usuario"];
$title = "Historial Citas | Usuario";
require_once("vistas/vista_superior.php");
?>

<!-- INICIO del contenido principal -->

<div class="panel-header" style="background-color: #24A875;">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Historial de Citas</h2>

            </div>
        </div>
    </div>
</div>

<div class="page-inner mt--5">

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Citas Confirmadas</h3>
        </div>
        <div class="card-body">
            <div id="resultado">
            </div>
        </div>
    </div>


</div>




<!-- FIN de contenido principal -->

<?php
require_once("vistas/vista_inferior.php");
?>
<!-- Modal para estado citas -->
<div class="modal fade" id="modalEstado" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Estado</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_estado_citas">
                    <input type="hidden" name="id_Usuario" id="usuario">
                    <label>Estado de Cita:</label>
                    <select name="estado" class="form-control" id="estado">
                        <option value="Confirmado">Confirmado</option>
                        <option value="Pendiente">Pendiente</option>
                        <option value="Cancelado">Cancelado</option>
                    </select>
                </form>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                <button type="button" id="btn_estado_citas" class="btn btn-primary" data-dismiss="modal">Aceptar</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        historialCitas();

    });
</script>
<?php
session_start();
$usuario = $_SESSION["usuario"];
$title = "Reporte Citas | Administrador";
require_once("vistas/vista_superior.php");
?>

<!-- INICIO del contenido principal -->

<div class="panel-header" style="background-color: #24A875;">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Reportes de Citas</h2>
            </div>
        </div>
    </div>
</div>

<div class="page-inner mt--5">

    <div class="card">
        <div class="card-body">
            <form method="post" action="php/reportes/rep_citas.php" id="frm_reporte">
                <label>Fecha:</label>
                <input type="text" name="fecha" id="fecha" class=" calendario_completo form-control" placeholder="Seleccione una fecha" required>
            </form>
            <button type="button" id="btn_reporte" class="btn btn-primary mt-3">Generar Reporte</button>
        </div>

    </div>
    <!-- /.card -->
</div>

<!-- FIN de contenido principal -->

<?php
require_once("vistas/vista_inferior.php");
?>


<script>
    $(document).ready(function() {
        calendarioCompleto();


        $('#btn_reporte').click(function() {

            if ($("#frm_reporte").valid()) {

                $("#frm_reporte").submit();

                //var fecha = $('#fecha').val();

                //var datos = $("#frm_reporte").serialize();

                //reporteCitas(datos)

                //location.href = 'php/reportes/reporte.php?fecha=' + fecha;

            }


        });


    });
</script>
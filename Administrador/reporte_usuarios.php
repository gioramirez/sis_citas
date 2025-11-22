<?php
session_start();
$usuario = $_SESSION["usuario"];
$title = "Reporte Usuarios | Administrador";
require_once("vistas/vista_superior.php");
?>

<!-- INICIO del contenido principal -->

<div class="panel-header" style="background-color: #24A875;">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Reportes de Usuarios</h2>
            </div>
        </div>
    </div>
</div>

<div class="page-inner mt--5">

    <div class="card">
        <div class="card-body">
        <p>Se generará un reporte en PDF de todos los Usuarios registrados</p>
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
            location.href = 'php/reportes/rep_usuarios.php';

        });


    });
</script>
<?php
session_start();
$usuario = $_SESSION["usuario"];
$title = "Confirguración | Usuario";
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
  <div class="row">
    <div class="col-md-6">
      <div class="card">
        <div class="card-header">
          Información General
        </div>
        <div class="card-body">
          <label>Nombre</label>
          <input type="text" class="form-control lbl_nombre font-weight-bold"  readonly />

          <label>Apellido</label>
          <input type="text" class="form-control lbl_apellido font-weight-bold"  readonly />

          <label>Correo Electrónico</label>
          <input type="text" class="form-control lbl_correo font-weight-bold" readonly /><br>

          <button class="btn btn-primary" data-toggle="modal" data-target="#modalEditarInformacion">Editar Información</button>

        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card">
        <div class="card-header">
          Información de la Cuenta
        </div>
        <div class="card-body">
          <label>Nombre de Usuario</label>
          <input type="text" class="form-control lbl_usuario font-weight-bold" readonly /><br>

          <button class="btn btn-primary" data-toggle="modal" data-target="#modalEditarContraseña">Cambiar Contraseña</button>

        </div>
      </div>


    </div>
  </div>

</div>

<!-- FIN de contenido principal -->

<?php
require_once("vistas/vista_inferior.php");
?>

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
            <input type="password" name="contraseña" class="form-control" required />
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

<!-- Modal para editar informacion -->
<div class="modal fade" id="modalEditarInformacion" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Cambiar Información</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form method="post" id="frm_editar_informacion">
          <input type="hidden" name="id" class="form-control lbl_token_id" />
          <div class="form-group">
            <label>Correo Electrónico</label>
            <input type="email" name="correo" id="correo" class="form-control lbl_correo" required />
          </div>
        </form>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dark" data-dismiss="modal">Cerrar</button>
        <button type="button" id="btn_editar_informacion" class="btn btn-primary">Editar</button>
      </div>
    </div>
  </div>
</div>


<script type="text/javascript">
  $(document).ready(function() {


    mostrarUsuarioConfiguracion();


  });
</script>


<script type="text/javascript">
  $(document).ready(function() {


    $('#btn_editar_contraseña').click(function() {

      if ($("#frm_editar_contraseña").valid()) {

        var datos = $("#frm_editar_contraseña").serialize();

        editarContraseña(datos);

        $('#modalEditarContraseña').modal('toggle');

      }

    });

    $('#btn_editar_informacion').click(function() {

      if ($("#frm_editar_informacion").valid()) {

        var datos = $("#frm_editar_informacion").serialize();

        editarInformacion(datos);

        $('#modalEditarInformacion').modal('toggle');

      }

    });


  });
</script>
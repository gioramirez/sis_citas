<?php
session_start();
$usuario = $_SESSION["usuario"];
$title = "Administrar Usuarios | Administrador";
require_once("vistas/vista_superior.php");
?>

<!-- INICIO del contenido principal -->

<div class="panel-header" style="background-color: #24A875;">
  <div class="page-inner py-5">
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
      <div>
        <h2 class="text-white pb-2 fw-bold">Usuarios</h2>
        <h5 class="text-white op-7 mb-2">Lista de Usuarios Registados</h5>
      </div>
      <div class="ml-md-auto py-2 py-md-0">
        <button class="btn btn-white btn-border btn-round mr-2" data-toggle="modal" data-target="#modalAgregarUsuario">Agregar Usuario</button>
      </div>
    </div>
  </div>
</div>

<div class="page-inner mt--5">

  <div class="card">
    <div class="card-body">
      <div id="resultado">

      </div>
    </div>
  </div>
  <!-- /.card -->
</div>

<!-- FIN de contenido principal -->

<?php
require_once("vistas/vista_inferior.php");
?>


<!-- Modal para agregar -->
<div class="modal fade" id="modalAgregarUsuario" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Agregar Usuario</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form method="post" id="frm_registro_usuarios">
          <div class="form-group">
            <label>Nombre de Usuario</label>
            <input type="text" name="usuario" id="usuario" class="form-control" placeholder="Ingrese el usuario " required />
            <div id="resultado_usuario"></div>
          </div>
          <div class="form-group">
            <label>Contraseña</label>
            <input type="password" name="contraseña" id="pass" class="form-control" required />
          </div>
          <div class="form-group">
            <label>Vuelva a introducir la contraseña</label>
            <input type="password" name="contraseña2" class="form-control">
          </div>
          <div class="form-group">
            <label>Nombres</label>
            <input type="text" name="nombre" class="form-control" required />
          </div>
          <div class="form-group">
            <label>Apeliidos</label>
            <input type="text" name="apellido" class="form-control" required />
          </div>
          <div class="form-group">
            <label>Correo Electrónico</label>
            <input type="email" name="correo" class="form-control" required />
          </div>
        </form>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dark" data-dismiss="modal">Cerrar</button>
        <button type="button" id="btn_registro" class="btn btn-primary">Agregar</button>
      </div>
    </div>
  </div>
</div>


<!-- Modal para editar -->
<div class="modal fade" id="modalEditarUsuario" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Editar Usuario</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form method="post" id="frm_editar_usuario">
          <input type="hidden" name="token_id" class="token_id">
            <div class="form-group">
              <label>Correo Electrónico</label>
              <input type="email" name="correo" id="correo" class="form-control" required />
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dark" data-dismiss="modal">Cerrar</button>
        <button type="button" id="btn_editar_usuario" class="btn btn-primary">Editar</button>
      </div>
    </div>
  </div>
</div>



<!-- Modal para contraseña -->
<div class="modal fade" id="modalEditarContraseña" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Editar Usuario</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form method="post" id="frm_editar_contraseña_usuario">
          <input type="hidden" name="token_id" class="token_id">
          <div class="form-group mb-4">
            <label>Contraseña</label>
            <input type="password" name="contraseña" id="e_pass" class="form-control">
          </div>
          <div class="form-group">
            <label>Vuelva a introducir la contraseña</label>
            <input type="password" name="contraseña2" class="form-control">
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

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        ...
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>



<script>
  $(document).ready(function() {
    mostrarUsuarios();


    $('#usuario').on('keyup', function() {

      var usuario = $(this).val();

      if (usuario.length >= 6) {
        var datos = 'usuario=' + usuario;

        comprobarUsuarioDisponible(datos);
      }


    });




    $('#btn_registro').click(function() {

      if ($("#frm_registro_usuarios").valid()) {
        var datos = $("#frm_registro_usuarios").serialize();

        insertarUsuarios(datos);

        $('#modalAgregarUsuario').modal('toggle');

      }
    });

    $('#btn_editar_usuario').click(function() {

      if ($("#frm_editar_usuario").valid()) {
        var datos = $("#frm_editar_usuario").serialize();

        editarUsuario(datos);

        $('#modalEditarUsuario').modal('toggle');

      }

    });

    $('#btn_editar_contraseña').click(function() {

      if ($("#frm_editar_contraseña_usuario").valid()) {
        var datos = $("#frm_editar_contraseña_usuario").serialize();

        editarContraseñaUsuario(datos);

        $('#modalEditarContraseña').modal('toggle');

      }

    });

  });
</script>
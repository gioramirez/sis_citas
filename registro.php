<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registro</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">

    <link rel="stylesheet" href="assets/plugins/bootstrap/bootstrap.min.css">

    <link rel="stylesheet" href="assets/plugins/atlantis/atlantis_login.css">

</head>

<body class="login">

    <div class="wrapper wrapper-login">
        <div class="container container-login">
            <h3 class="text-center">Registro</h3>
            <form method="post" id="frm_registro_usuario">
                <div class="login-form">
                    <div class="form-group">
                        <label>Nombre de Usuario</label>
                        <input type="text" name="usuario" id="usuario" class="form-control form-control-sm" placeholder="Ingrese el usuario " required />
                        <div id="resultado"></div>
                    </div>
                    <div class="form-group">
                        <label>Contraseña</label>
                        <input type="password" name="contraseña" id="pass" class="form-control form-control-sm" placeholder="Contraseña" required />
                    </div>
                    <div class="form-group">
                        <label>Vuelva a introducir la contraseña</label>
                        <input type="password" name="contraseña2" class="form-control form-control-sm" placeholder="Repetir Contraseña" required>
                    </div>
                    <div class="form-group">
                        <label>Ingrese su Nombre</label>
                        <input type="text" name="nombre" class="form-control form-control-sm" placeholder="Nombre" required />
                    </div>
                    <div class="form-group">
                        <label>Ingrese su Apeliido</label>
                        <input type="text" name="apellido" class="form-control form-control-sm" placeholder="Apellido" required />
                    </div>

                    <div class="form-group">
                        <label>Ingrese su Correo Electronico</label>
                        <input type="email" name="correo" id="correo" class="form-control form-control-sm" placeholder="Correo" required />
                    </div>

                    <button class="btn btn-primary btn-block" id="btn_registro" type="button">REGISTRARME</button>
                    <a href="./" class="btn btn-danger btn-block" type="button">CANCELAR</a>
                </div>
            </form>

        </div>
    </div>



    <!--   Core JS Files   -->
    <script src="assets/plugins/jquery/jquery-3.5.1.min.js"></script>
    <script src="assets/plugins/popper/popper.min.js"></script>
    <!-- Sweet Alert -->
    <script src="assets/plugins/sweetalert/sweetalert.min.js"></script>
    <!-- Jquery Validate -->
    <script src="assets/plugins/jquery-validation/jquery.validate.min.js"></script>
    <!-- Validaciones -->
    <script src="js/validaciones.js"></script>
    <!-- Funciones de Registro -->
    <script src="js/funciones_registro.js"></script>
</body>

</html>

<script>
    $(document).ready(function() {
        $('#btn_registro').click(function() {
            if ($("#frm_registro_usuario").valid()) {
                var datos = $("#frm_registro_usuario").serialize();

                insertarUsuarios(datos);

            }
        });

        $('#usuario').on('keyup', function() {

            var usuario = $(this).val();

            if (usuario.length >= 6) {
                var datos = 'usuario=' + usuario;

                comprobarUsuarioDisponible(datos);
            }

        });

    });
</script>
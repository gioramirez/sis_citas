<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recuperar Contraseña</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

    <link rel="stylesheet" href="assets/plugins/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="assets/plugins/atlantis/atlantis_login.css">




</head>

<body class="login">

    <div class="wrapper wrapper-login">
        <div class="container container-login">
            <h3 class="text-center">Recuperar Contraseña</h3>
            <form method="post" id="frm_recuperar_contraseña">
                <div class="login-form">
                    <b>Ingrese su correo electronico</b>
                    <input type="email" name="correo" class="form-control" placeholder="Correo" required><br>
                    <button type="button" class="btn btn-primary btn-block" id="btn_recuperar_contraseña">Recuperar Contraseña</button>
                    <a href="./" class="btn btn-danger btn-block" type="button">CANCELAR</a>
                </div>
            </form>

        </div>
    </div>


    <!--   Core JS Files   -->
    <script src="assets/plugins/jquery/jquery-3.5.1.min.js"></script>
    <script src="assets/plugins/popper/popper.min.js"></script>
    <script src="assets/plugins/bootstrap/bootstrap.min.js"></script>
    <!-- Sweet Alert -->
    <script src="assets/plugins/sweetalert/sweetalert.min.js"></script>
    <!-- Jquery Validate -->
    <script src="assets/plugins/jquery-validation/jquery.validate.min.js"></script>
    <!-- Validaciones -->
    <script src="js/validaciones.js"></script>
    <!--Funciones Registro y Recuperacion -->
    <script src="js/funciones_registro.js"></script>

</body>

</html>

<script>
    $(document).ready(function() {

        $('#btn_recuperar_contraseña').click(function() {
            if ($("#frm_recuperar_contraseña").valid()) {
                var datos = $("#frm_recuperar_contraseña").serialize();

                enviarCorreo(datos);

            }
        });

    });
</script>
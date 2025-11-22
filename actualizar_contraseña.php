<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Actualizar Contraseña</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

    <link rel="stylesheet" href="assets/plugins/bootstrap-mod/bootstrap.min.css">

</head>

<body class="login">

    <?php

    //http://localhost/Como-recuperar-clave-de-usuario-usando-PHP-y-MYSQL/nuevaClave.php?tokenUser=fdsfsdfFfDF&id=12
    if ($_REQUEST['tokenclave'] != "" && $_REQUEST['id'] != "") { ?>



        <section class="vh-100 bg-dark">
            <div class="container py-5 h-100">
                <div class="row d-flex justify-content-center align-items-center h-100">
                    <div class="col-12 col-md-8 col-lg-6 col-xl-5">
                        <div class="card shadow-2-strong" style="border-radius: 1rem;">
                            <div class="card-body p-5 text-center">
                                <form method="post" id="frm_actualizar_contraseña" style="width: 40rem;">
                                    <h3 class="text-center">ACTUALIZAR CONTRASEÑA</h3>
                                    <input type="text" name="id_Usuario" value="<?php echo $_REQUEST['id']; ?>" hidden="true">
                                    <input type="text" name="tokenclave" id="pass" value="<?php echo $_REQUEST['tokenclave']; ?>" hidden="true">
                                    <b>Ingrese su nueva contraseña</b>
                                    <input type="password" name="contraseña" class="form-control" placeholder="Contraseña" required><br>
                                    <button type="button" class="btn btn-primary btn-block" id="btn_actualizar_contraseña">Actualizar Contraseña</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="wrapper wrapper-login">
            <div class="container container-login">
                <h3 class="text-center">Actualizar Contraseña</h3>
                <form method="post" id="frm_actualizar_contraseña">
                    <div class="login-form">
                        <input type="text" name="id_Usuario" value="<?php echo $_REQUEST['id']; ?>" hidden="true">
                        <input type="text" name="tokenclave" id="pass" value="<?php echo $_REQUEST['tokenclave']; ?>" hidden="true">
                        <b>Ingrese su nueva contraseña</b>
                        <input type="password" name="contraseña" class="form-control" required><br>
                        <button type="button" class="btn btn-primary btn-block" id="btn_actualizar_contraseña">Actualizar Contraseña</button>

                    </div>
                </form>

            </div>
        </div>


    <?php
    } else { ?>
        <meta http-equiv="refresh" content="0;url=index.php" />
    <?php } ?>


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
    <!--Funciones Login -->
    <script src="js/funciones_registro.js"></script>

</body>

</html>



<script>
    $(document).ready(function() {

        $('#btn_actualizar_contraseña').click(function() {
            if ($("#frm_actualizar_contraseña").valid()) {
                var datos = $("#frm_actualizar_contraseña").serialize();

                actualizarContraseña(datos);

            }
        });

    });
</script>
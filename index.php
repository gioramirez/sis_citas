<?php
/* session_start();
require_once("clases/class_login.php");

$conexion = new Login();


if (isset($_POST["login"])) {
  $usuario = $_POST["usuario"];
  //$pass = $_POST["contraseña"];
  $resultado = $conexion->loginUsuario($usuario);

  if (count($resultado) > 0  && password_verify($_POST['contraseña'], $resultado["pass"])) {


    if ($resultado["rol"] == "Admin") {
      $_SESSION["id_usuario"] = $resultado["id_Usuario"];
      $_SESSION["usuario"] = $resultado["usuario"];
      header("location: Administrador/index.php");
    } else if ($resultado["rol"] == "Usuario") {
      $_SESSION["id_usuario"] = $resultado["id_Usuario"];
      $_SESSION["usuario"] = $resultado["usuario"];

      header("location: Usuarios/index.php");
    } else if ($resultado["rol"] == "Revisador") {
      $_SESSION["id_usuario"] = $resultado["id_Usuario"];
      $_SESSION["usuario"] = $resultado["usuario"];


      header("location: Revisador/index.php");
    }
  } else {
    echo "<script>alertError();</script>";
  }
}
 */

?>


<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Iniciar Sesión</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

  <link rel="stylesheet" href="assets/plugins/bootstrap/bootstrap.min.css">

  <link rel="stylesheet" href="assets/plugins/atlantis/atlantis_login.css">




</head>

<body class="login">
  
  <div class="wrapper wrapper-login">
    <div class="container container-login">
      <h3 class="text-center">Iniciar Sesión</h3>
      <form method="post" id="frm_login">
        <div class="login-form">

          <div class="form-group form-floating-label">
            <input id="usuario" name="usuario" type="text" class="form-control input-border-bottom" required>
            <label for="usuario" class="placeholder">Usuario</label>
          </div>
          <div class="form-group form-floating-label">
            <input id="contraseña" name="contraseña" type="password" class="form-control input-border-bottom" required>
            <label for="contraseña" class="placeholder">Contraseña</label>
            <div class="show-password">
              <i class="icon-eye"></i>
            </div>
          </div>
          <a href="recuperar_contraseña.php" class="link float-right">Olvidó su contraseña?</a>
        </div>
        <div class="form-action mb-3">
          <input type="submit" name="login" class="btn btn-primary btn-block" value="Iniciar Sesión">
        </div>
        <div class="login-account">
          <span class="msg">¿No tienes cuenta?</span>
          <a href="registro.php" id="show-signup" class="link">Regístrate Aquí</a>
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
  <!--Funciones Login -->
  <script src="js/funciones_login.js"></script>

</body>

</html>



<?php 

session_start();
require_once("clases/class_login.php");

$conexion = new Login();

if (isset($_POST["login"])) {
  $usuario = $_POST["usuario"];
  $resultado = $conexion->loginUsuario($usuario);

  if ($resultado && password_verify($_POST['contraseña'], $resultado["pass"])) {

    $_SESSION["id_usuario"] = $resultado["id_usuario"];
    $_SESSION["usuario"] = $resultado["usuario"];

    if ($resultado["rol"] == "Admin") {
      header("location: Administrador/index.php");
    } elseif ($resultado["rol"] == "Usuario") {
      header("location: Usuarios/index.php");
    } elseif ($resultado["rol"] == "Revisador") {
      header("location: Revisador/index.php");
    }
  } else {
    echo "<script>alertError();</script>";
  }
}


?>


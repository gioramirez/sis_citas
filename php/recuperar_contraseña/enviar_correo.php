<?php
require_once("../../clases/class_login.php");

$conexion = new Login();

$correo = trim($_POST['correo']);


$resultado = $conexion->verificarCorreo($correo);

if($resultado){

    function tokenClave($length = 20) {
        return substr(str_shuffle(str_repeat($x='0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklymopkz', ceil($length/strlen($x)) )),1,$length);
    }

    $TokenClave = tokenClave();

    $agregartoken = $conexion->agregarTokenClave($TokenClave,$correo);

    $linkRecuperar = "https://permutasalcuadrado.com/Como-recuperar-clave-de-usuario-usando-PHP-y-MYSQL/actualizar_contraseña.php?id=".$resultado["id_Usuario"]."&tokenclave=".$TokenClave;

    $destinatario = $correo; 
    $asunto  = "Recuperando Clave - SISTEMA CITAS";
    $cuerpo = '
        <!DOCTYPE html>
        <html lang="es">
        <head>
        <title>Recuperar Clave de Usuario</title>';
    $cuerpo .= ' 
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: "Roboto", sans-serif;
            font-size: 16px;
            font-weight: 300;
            color: #888;
            background-color:rgba(230, 225, 225, 0.5);
            line-height: 30px;
            text-align: center;
        }
        .contenedor{
            width: 80%;
            min-height:auto;
            text-align: center;
            margin: 0 auto;
            background: #ececec;
            border-top: 3px solid #E64A19;
        }
        .btnlink{
            padding:15px 30px;
            text-align:center;
            background-color:#cecece;
            color: crimson !important;
            font-weight: 600;
            text-decoration: blue;
        }
        .btnlink:hover{
            color: #fff !important;
        }
        .imgBanner{
            width:100%;
            margin-left: auto;
            margin-right: auto;
            display: block;
            padding:0px;
        }
        .misection{
            color: #34495e;
            margin: 4% 10% 2%;
            text-align: center;
            font-family: sans-serif;
        }
        .mt-5{
            margin-top:50px;
        }
        .mb-5{
            margin-bottom:50px;
        }
        </style>
    ';

    $cuerpo .= '
    </head>
    <body>
        <div class="contenedor">
        <img class="imgBanner" src="https://permutasalcuadrado.com/Como-recuperar-clave-de-usuario-usando-PHP-y-MYSQL/assets/images/banner2.png">
            <p>&nbsp;</p>
            <p>&nbsp;</p>
        <table style="max-width: 600px; padding: 10px; margin:0 auto; border-collapse: collapse;">
        <tr>
            <td style="padding: 0">
                <img style="padding: 0; display: block" src="https://permutasalcuadrado.com/Como-recuperar-clave-de-usuario-usando-PHP-y-MYSQL/assets/images/banner.jpg" width="100%">
            </td>
        </tr>
        
        <tr>
            <td style="background-color: #ffffff;">
                <div class="misection">
                    <h2 style="color: red; margin: 0 0 7px">Hola, '.$resultado["nombre"].''.$resultado["apellido"].'</h2>
                    <p style="margin: 2px; font-size: 18px">entra en el link para que puedas recuperar tu clave </p>
                    <p>&nbsp;</p>
                    <p>&nbsp;</p>
                    <a href='.$linkRecuperar.' class="btnlink">Recuperar mi clave</a>
                    <p>&nbsp;</p>
                    <p>&nbsp;</p>
                    <img style="padding: 0; display: block" src="https://permutasalcuadrado.com/Como-recuperar-clave-de-usuario-usando-PHP-y-MYSQL/assets/images/work.gif" width="100%">
                    <p>&nbsp;</p>
                </div>
            </td>
        </tr>
        <tr>
            <td style="background-color: #ffffff;">
            <div class="misection">
                <h2 style="color: red; margin: 0 0 7px">Visitar Canal de Youtube</h2>
                <img style="padding: 0; display: block" src="https://permutasalcuadrado.com/Como-recuperar-clave-de-usuario-usando-PHP-y-MYSQL/assets/images/canal.png" width="100%">
            </div>
            
            <div class="mb-5 misection">  
            <p>&nbsp;</p>
                <a href="https://www.youtube.com/channel/UCodSpPp_r_QnYIQYCjlyVGA" class="btnlink">Visitar Canal </a>
            </div>
            </td>
        </tr>
        <tr>
            <td style="padding: 0;">
                <img style="padding: 0; display: block" src="https://permutasalcuadrado.com/Como-recuperar-clave-de-usuario-usando-PHP-y-MYSQL/assets/images/footer.png" width="100%">
            </td>
        </tr>
    </table>'; 

    $cuerpo .= '
        </div>
        </body>
    </html>';

    $headers  = "MIME-Version: 1.0\r\n"; 
    $headers .= "Content-type: text/html; charset=iso-8859-1\r\n"; 
    $headers .= "From: tacolocoqwerty@gmail.com\r\n"; 
    $headers .= "Reply-To: "; 
    $headers .= "Return-path:"; 
    $headers .= "Cc:"; 
    $headers .= "Bcc:"; 
    if(mail($destinatario,$asunto,$cuerpo,$headers)){

        echo "1";
        exit();
    }
    
}else{
    echo "0";
}




?>
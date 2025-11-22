<?php 

require_once("conexion.php");

class Login extends Conexion{

    //función para iniciar sesión en el sistema
    public function loginUsuario($usuario){
        $sql = "SELECT * FROM usuarios WHERE usuario = :usuario";
        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(':usuario', $usuario, PDO::PARAM_STR);              
        $consulta->execute();
        return $consulta->fetch(PDO::FETCH_ASSOC);
         
    }

    //función para registrar usuarios
    public function insertarUsuario($usuario,$token_id,$pass,$nombre,$apellido,$correo){
        $sql = "INSERT INTO usuarios(usuario,token_id,pass,nombre,apellido,correo,rol) VALUES(:usuario,:token_id,:pass,:nombre,:apellido,:correo,'Usuario')";
        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(':usuario', $usuario, PDO::PARAM_STR);
        $consulta->bindValue(':token_id', $token_id, PDO::PARAM_STR);
        $consulta->bindValue(':pass', $pass, PDO::PARAM_STR);   
        $consulta->bindValue(':nombre', $nombre, PDO::PARAM_STR);   
        $consulta->bindValue(':apellido', $apellido, PDO::PARAM_STR);        
        $consulta->bindValue(':correo', $correo, PDO::PARAM_STR);     
        //$resultado->bindValue(':rol', $pass, PDO::PARAM_STR);     
       echo $consulta->execute();
         //hay que mostrar echo         
    }


    //función para comprobar si existe el nombre de usuario
    public function comprobarUsuarioDisponible($usuario){
        $sql = "SELECT * FROM usuarios WHERE usuario = :usuario";
        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(':usuario', $usuario, PDO::PARAM_STR);
        //$consulta->bindValue(':pass', $pass, PDO::PARAM_STR);        
        $consulta->execute();
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    //función para verificar si el correo existe 
    public function verificarCorreo($correo){
        $sql = "SELECT * FROM usuarios WHERE correo = :correo and rol = 'usuario'";
        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(':correo', $correo, PDO::PARAM_STR);              
        $consulta->execute();
        return $consulta->fetch(PDO::FETCH_ASSOC);

    }

    //función para verificar token clave y id de usaurio para actualizar la contraseña
    public function verificarTokenClave($tokenclave,$idUsuario){
        $sql = "SELECT * FROM usuarios where id_Usuario = :id_Usuario and tokenclave = :tokenclave";
        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(':tokenclave', $tokenclave, PDO::PARAM_STR); 
        $consulta->bindValue(':id_Usuario', $idUsuario, PDO::PARAM_INT);              
        $consulta->execute();
        return $consulta->fetch(PDO::FETCH_ASSOC);

    }

    //función para agregar token clave al usuario para poder actualizar la contraseña
    public function agregarTokenClave($tokenclave,$correo){
        $sql = "UPDATE usuarios SET tokenclave = :tokenclave where correo = :correo";
        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(':tokenclave', $tokenclave, PDO::PARAM_STR);
        $consulta->bindValue(':correo', $correo, PDO::PARAM_STR);                
        $consulta->execute();        
    }

    //función para actualizar la contraseña del usuario
    public function actualizarContraseña($pass,$tokenclave,$idUsuario){
        $sql = "UPDATE usuarios SET pass = :pass where id_Usuario = :id_Usuario and tokenclave = :tokenclave";
        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(':pass', $pass, PDO::PARAM_STR); 
        $consulta->bindValue(':tokenclave', $tokenclave, PDO::PARAM_STR);
        $consulta->bindValue(':id_Usuario', $idUsuario, PDO::PARAM_INT);                        
        echo $consulta->execute();        
    }


    //ficha 
    function tokenCSRF(){
        $ficha = bin2hex(random_bytes(32));
        return $_SESSION['ficha'] = $ficha;
    }

    function validarToken($ficha){
        if(isset($_SESSION['ficha']) && hash_equals($_SESSION['ficha'], $ficha)){
            unset($_SESSION['ficha']);
            return true;
        }
        return false;
    }








}
?>
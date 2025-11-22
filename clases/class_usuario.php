<?php 

require_once("conexion.php");

class Usuario extends Conexion{

//FUNCIONES PARA ADMINISTRADOR Y USUARIO

    //función para mostrar usuarios
    public function mostrarUsuarios(){
        $sql = "SELECT * FROM usuarios where rol = 'Usuario'";
        $consulta = $this->conexion->prepare($sql);      
        $consulta->execute();
         return $consulta->fetchAll();
    }

    //función para obtener el token del usuario de la bd
    public function obtenerToken($token_id){
        $sql = "SELECT token_id FROM usuarios where token_id = :token_id and  rol = 'Usuario'";
        $consulta = $this->conexion->prepare($sql);  
        $consulta->bindValue(':token_id', $token_id, PDO::PARAM_STR);    
        $consulta->execute();
         return $consulta->fetch(PDO::FETCH_ASSOC);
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

    //función para insertar usuario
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

    //funcion para obtener los datos y mostrarlo en ventana modal
    public function obtenerDatosUsuario($token_id){
        $sql = "SELECT * FROM usuarios where token_id = :token_id and rol = 'Usuario'";
        $consulta = $this->conexion->prepare($sql);  
        $consulta->bindValue(':token_id', $token_id, PDO::PARAM_STR);    
        $consulta->execute();
         return $consulta->fetch();
    }

    //función para verificar si el correo existe al editar usuario
    public function verificarCorreoEditar($correo,$token_id){
        $sql = "SELECT * FROM usuarios WHERE correo = :correo and token_id = :token_id and rol = 'usuario'";
        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(':correo', $correo, PDO::PARAM_STR); 
        $consulta->bindValue(':token_id', $token_id, PDO::PARAM_STR);                
        $consulta->execute();
        return $consulta->fetch(PDO::FETCH_ASSOC);

    }

    //función para editar usuario
    public function editarUsuario($correo,$token_id){
        $sql = "UPDATE usuarios SET correo = :correo where token_id = :token_id";
        $consulta = $this->conexion->prepare($sql);               
        $consulta->bindValue(':token_id', $token_id, PDO::PARAM_STR); 
        $consulta->bindValue(':correo', $correo, PDO::PARAM_STR);     
        
       echo $consulta->execute();
         //hay que mostrar echo
    }

    //función para editar contraseña usuario
    public function editarContraseñaUsuario($pass,$token_id){
        $sql = "UPDATE usuarios SET pass = :pass where token_id = :token_id";
        $consulta = $this->conexion->prepare($sql);        
        $consulta->bindValue(':pass', $pass, PDO::PARAM_STR);         
        $consulta->bindValue(':token_id', $token_id, PDO::PARAM_STR);            
        
       echo $consulta->execute();
         //hay que mostrar echo
    }

    //función oara eliminar usuario
    public function eliminarusuario($token_id){
        $sql = "DELETE FROM usuarios where token_id = :token_id";
        $consulta = $this->conexion->prepare($sql);        
        $consulta->bindValue(':token_id', $token_id, PDO::PARAM_STR);     
        echo $consulta->execute();
         //hay que mostrar echo
    }


    //función para editar la contraseña del usuario
    public function editarContraseña($pass,$id){
        $sql = "UPDATE usuarios SET pass = :pass where id_usuario = :id";
        $consulta = $this->conexion->prepare($sql);        
        $consulta->bindValue(':pass', $pass, PDO::PARAM_STR); 
        $consulta->bindValue(':id', $id, PDO::PARAM_INT);     
        echo $consulta->execute();
         //hay que mostrar echo
    }




}

?>
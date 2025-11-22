<?php 

require_once("conexion.php");

class Configuracion extends Conexion{

//FUNCIONES PARA USUARIO

    //función para mostrar los datos del usuario
    public function mostrarUsuarioConfiguracion($idUsuario){
        $sql = "SELECT * FROM usuarios where id_Usuario = :id_Usuario";
        $consulta = $this->conexion->prepare($sql);  
        $consulta->bindValue(':id_Usuario', $idUsuario, PDO::PARAM_INT);    
        $consulta->execute();
        return $consulta->fetch();        
    }

    //función para editar la contraseña del usuario
    public function editarContraseña($pass,$token_id){
        $sql = "UPDATE usuarios SET pass = :pass where token_id = :token_id";
        $consulta = $this->conexion->prepare($sql);        
        $consulta->bindValue(':pass', $pass, PDO::PARAM_STR); 
        $consulta->bindValue(':token_id', $token_id, PDO::PARAM_STR);   
        echo $consulta->execute();
         //hay que mostrar echo
    }

    //función para editar los datos del usuario
    public function editarInformacion($correo,$token_id){
        $sql = "UPDATE usuarios SET correo = :correo where token_id = :token_id";
        $consulta = $this->conexion->prepare($sql);       
        $consulta->bindValue(':correo', $correo, PDO::PARAM_STR);  
        $consulta->bindValue(':token_id', $token_id, PDO::PARAM_STR);     
        echo $consulta->execute();
         //hay que mostrar echo
    }

     //función para verificar si el correo coincide al editar información del usuario
    public function verificarCorreoEditar($correo,$token_id){
        $sql = "SELECT * FROM usuarios WHERE correo = :correo and token_id = :token_id and rol = 'usuario'";
        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(':correo', $correo, PDO::PARAM_STR); 
        $consulta->bindValue(':token_id', $token_id, PDO::PARAM_STR);                
        $consulta->execute();
        return $consulta->fetch(PDO::FETCH_ASSOC);

    }

     //función para verificar si el correo existe 
    public function verificarCorreo($correo){
        $sql = "SELECT * FROM usuarios WHERE correo = :correo and rol = 'usuario'";
        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(':correo', $correo, PDO::PARAM_STR);              
        $consulta->execute();
        return $consulta->fetch(PDO::FETCH_ASSOC);

    } 

}

?>
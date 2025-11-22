<?php 

require_once("conexion.php");

class Citas extends Conexion{

//FUNCIONES PARA ADMINISTRADOR 

    //función para obtener y mostrar la fecha habilitada para las citas
    public function obtenerDatosFecha(){
        $sql = "SELECT semana,hab_fecha FROM configuracion";
        $consulta = $this->conexion->prepare($sql);      
        $consulta->execute();
        return $consulta->fetch();        
    }

    //función para editar la fecha habilitada para insertar las citas
    public function editarFecha($fecha){
        $sql = "UPDATE configuracion SET hab_fecha = :hab_fecha";
        $consulta = $this->conexion->prepare($sql);      
        $consulta->bindValue(':hab_fecha', $fecha, PDO::PARAM_STR);     
        echo $consulta->execute();
         //hay que mostrar echo
    }

    //función para mostrar los usuarios disponibles para insertar citas
    public function mostrarUsuariosDisponibles(){
        $sql = "SELECT * FROM usuarios WHERE id_usuario NOT IN (SELECT id_usuario FROM citas WHERE estado = 'Pendiente') AND rol = 'Usuario'";
        $consulta = $this->conexion->prepare($sql);      
        $consulta->execute();
         return $consulta->fetchAll();

    }

    //función para mostrar las horas disponibles para la cita del día actual
    public function mostrarHorasActualesDisponibles($fecha,$hora){
        $sql = "SELECT * FROM horas WHERE hora NOT IN (SELECT hora FROM citas where fecha = :fecha) and hora >= :hora";
        $consulta = $this->conexion->prepare($sql);    
        $consulta->bindValue(':fecha', $fecha, PDO::PARAM_STR);   
        $consulta->bindValue(':hora', $hora, PDO::PARAM_STR);   
        $consulta->execute();
         return $consulta->fetchAll();

    }

    //función para mostrar las horas disponibles para las próximas citas
    public function mostrarHorasDisponibles($fecha){
        $sql = "SELECT * FROM horas WHERE hora NOT IN (SELECT hora FROM citas where fecha = :fecha)";
        $consulta = $this->conexion->prepare($sql);    
        $consulta->bindValue(':fecha', $fecha, PDO::PARAM_STR);  
        $consulta->execute();
         return $consulta->fetchAll();

    }

    //función que muestra las citas pendientes
    public function mostrarCitasPendientes($fechaActual){
        $sql = "SELECT * FROM citas INNER JOIN usuarios on citas.id_Usuario = usuarios.id_usuario where rol = 'Usuario' and citas.estado = 'Pendiente' and citas.fecha = :fechaactual ORDER BY hora";
        $consulta = $this->conexion->prepare($sql);   
        $consulta->bindValue(':fechaactual', $fechaActual, PDO::PARAM_STR);      
        $consulta->execute();
         return $consulta->fetchAll();

    }

    //funcion que muestra las citas confirmadas
    public function mostrarCitasConfirmadas($fechaActual){
        $sql = "SELECT * FROM citas INNER JOIN usuarios on citas.id_Usuario = usuarios.id_usuario where usuarios.rol = 'Usuario' and citas.estado = 'Confirmado' and citas.fecha = :fechaactual ORDER BY hora";
        $consulta = $this->conexion->prepare($sql); 
        $consulta->bindValue(':fechaactual', $fechaActual, PDO::PARAM_STR);              
        $consulta->execute();
        return $consulta->fetchAll();       

    }


    //funcion para buscar citas pendientes
    public function buscarCitasPendientes($where){
        $sql = "SELECT * FROM citas INNER JOIN usuarios on citas.id_usuario = usuarios.id_usuario $where";
        $consulta = $this->conexion->prepare($sql);   
        //$consulta->bindValue(':wheree', $where, PDO::PARAM_STR);    
        $consulta->execute();
        return $consulta->fetchAll();      
        
    }

    //funcion para buscar citas confirmadas
    public function buscarCitasConfirmadas($where){
        $sql = "SELECT * FROM citas INNER JOIN usuarios on citas.id_usuario = usuarios.id_usuario $where";
        $consulta = $this->conexion->prepare($sql);   
        //$consulta->bindValue(':wheree', $where, PDO::PARAM_STR);    
        $consulta->execute();
        return $consulta->fetchAll();      
        
    }

    //funcion para buscar citas NUEVO
    public function buscarCitas($filtros = [])
    {
        $sql = "SELECT * FROM citas 
                INNER JOIN usuarios ON citas.id_usuario = usuarios.id_usuario
                WHERE usuarios.rol = 'Usuario'";

        $params = [];

        if (!empty($filtros['ticket'])) {
            $sql .= " AND citas.id_ticket = :ticket";
            $params[':ticket'] = $filtros['ticket'];
        }

        if (!empty($filtros['fecha'])) {
            $sql .= " AND citas.fecha = :fecha";
            $params[':fecha'] = $filtros['fecha'];
        }

        if (!empty($filtros['estado'])) {
            $sql .= " AND citas.estado = :estado";
            $params[':estado'] = $filtros['estado'];
        }

        $sql .= " ORDER BY hora";

        $consulta = $this->conexion->prepare($sql);

        foreach ($params as $key => $value) {
            $consulta->bindValue($key, $value, PDO::PARAM_STR);
        }

        $consulta->execute();
        return $consulta->fetchAll();
    }




    //funcion para mostrar el total de citas pendientes del dia actual
    public function conteoCitasPendientes($fecha){
        $sql = "SELECT COUNT(hora) AS num_citas_pendientes FROM citas WHERE fecha = :fecha AND estado = 'Pendiente'";
        $consulta = $this->conexion->prepare($sql); 
        $consulta->bindValue(':fecha', $fecha, PDO::PARAM_STR);     
        $consulta->execute();
         return $consulta->fetchAll();

    }

    //funcion para mostrar el total de citas confirmadas del dia actual
    public function conteoCitasConfirmadas($fecha){
        $sql = "SELECT COUNT(hora) AS num_citas_confirmadas FROM citas WHERE fecha = :fecha AND estado = 'Confirmado'";
        $consulta = $this->conexion->prepare($sql); 
        $consulta->bindValue(':fecha', $fecha, PDO::PARAM_STR);     
        $consulta->execute();
         return $consulta->fetchAll();

    }



//FUNCIONES PARA USUARIO Y ADMINISTRADOR (COMPARTIDO)

    //función para traer el id de cita para generar el numero de ticket
    public function numeroTicket(){
        $sql = "SELECT * FROM citas";
        $consulta = $this->conexion->prepare($sql);      
        $consulta->execute();
        return $consulta->fetchAll();        
    }

    //función para insertar citas
    public function insertarCitas($idTicket,$token_id,$fecha,$hora,$idUsuario){
        $sql = "INSERT INTO citas(id_ticket,token_id_cita,fecha,hora,id_usuario,estado) VALUES(:id_ticket,:token_id,:fecha,:hora,:id_usuario,'Pendiente')";
        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(':id_ticket', $idTicket, PDO::PARAM_STR); 
        $consulta->bindValue(':token_id', $token_id, PDO::PARAM_STR);
        $consulta->bindValue(':fecha', $fecha, PDO::PARAM_STR);
        $consulta->bindValue(':hora', $hora, PDO::PARAM_STR);   
        $consulta->bindValue(':id_usuario', $idUsuario, PDO::PARAM_INT);           
           
       echo $consulta->execute();
         //hay que mostrar echo
    }

    //función para obtener el id de la cita en ventana modal
    public function obtenerDatosCita($token_id_cita){
        $sql = "SELECT * FROM citas where token_id_cita = :token_id_cita";
        $consulta = $this->conexion->prepare($sql);     
        $consulta->bindValue(':token_id_cita', $token_id_cita, PDO::PARAM_STR);
        $consulta->execute();
         return $consulta->fetch();
    }

    //función para editar citas
    public function editarCitas($fecha,$hora,$token_id_cita){
        $sql = "UPDATE citas SET fecha = :fecha, hora = :hora  where token_id_cita = :token_id_cita";
        $consulta = $this->conexion->prepare($sql);        
        $consulta->bindValue(':fecha', $fecha, PDO::PARAM_STR);
        $consulta->bindValue(':hora', $hora, PDO::PARAM_STR);   
        $consulta->bindValue(':token_id_cita', $token_id_cita, PDO::PARAM_STR);           
           
       echo $consulta->execute();
         //hay que mostrar echo
    }

    //función para actualizar el estado de la cita
    public function actualizarEstado($estado,$token_id_cita){
        $sql = "UPDATE citas set estado = :estado where token_id_cita = :token_id_cita";
        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(':estado', $estado, PDO::PARAM_STR); 
        $consulta->bindValue(':token_id_cita', $token_id_cita, PDO::PARAM_STR); 
       echo $consulta->execute();
         //hay que mostrar echo
    }


    //función para mostrar detalles de la cita al usuario
    public function detalleCitas($idUsuario){
        $sql = "SELECT * FROM citas INNER JOIN usuarios on citas.id_Usuario = usuarios.id_usuario where rol = 'Usuario' and usuarios.id_usuario = :id_usuario and citas.estado = 'Pendiente' ORDER BY hora";
        $consulta = $this->conexion->prepare($sql);    
        $consulta->bindValue(':id_usuario', $idUsuario, PDO::PARAM_INT);    
        $consulta->execute();
         return $consulta->fetchAll();

    }

    //función para eliminar citas
    public function eliminarCitas($token_id_cita){
        $sql = "DELETE FROM citas where token_id_cita = :token_id_cita";
        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(':token_id_cita', $token_id_cita, PDO::PARAM_STR); 
       echo $consulta->execute();
         //hay que mostrar echo
    }

    //función para mostrar el historial de citas confirmadas al usuario
    public function historialCitas($idUsuario){
        $sql = "SELECT * FROM citas INNER JOIN usuarios on citas.id_Usuario = usuarios.id_usuario where citas.id_usuario = :id_usuario and rol = 'Usuario' and citas.estado = 'Confirmado' ORDER BY hora";
        $consulta = $this->conexion->prepare($sql);    
        $consulta->bindValue(':id_usuario', $idUsuario, PDO::PARAM_INT);      
        $consulta->execute();
         return $consulta->fetchAll();

    }

    //función para comprobar si hay una cita duplicada
    public function citasDuplicadas($idUsuario){
        $sql = "SELECT * FROM usuarios WHERE id_usuario IN (SELECT id_usuario FROM citas WHERE estado = 'Pendiente' AND id_usuario = :id_usuario) AND rol = 'Usuario'";
        $consulta = $this->conexion->prepare($sql);    
        $consulta->bindValue(':id_usuario', $idUsuario, PDO::PARAM_INT);            
        $consulta->execute();
         return $consulta->fetchAll();

    }

    //función para comprobar si hay una hora duplicada
    public function horaCitaDuplicada($hora,$fecha){
        $sql = "SELECT * FROM citas WHERE fecha = :fecha AND hora = :hora";
        $consulta = $this->conexion->prepare($sql);    
        $consulta->bindValue(':hora', $hora, PDO::PARAM_STR);   
        $consulta->bindValue(':fecha', $fecha, PDO::PARAM_STR);            
        $consulta->execute();
         return $consulta->fetchAll();

    }




    //REPORTES

    public function reporteCitas($fecha){
        // $sql = "SELECT COUNT(id_Cita) AS num FROM citas";
         $sql = "SELECT * FROM citas INNER JOIN usuarios on citas.id_usuario = usuarios.id_usuario where citas.fecha = :fecha AND citas.estado = 'Confirmado'";
         $consulta = $this->conexion->prepare($sql);  
         $consulta->bindValue(':fecha', $fecha, PDO::PARAM_STR);    
         $consulta->execute();
         return $consulta->fetchAll();        
     }



    


  
    



}

?>
<?php 

require_once("conexion.php");

class Configuracion extends Conexion{

//FUNCIONES PARA ADMINISTRADOR
    
    //función para mostrar la configuración
    public function mostrarConfiguracion(){
        $sql = "SELECT * FROM configuracion";
        $consulta = $this->conexion->prepare($sql);      
        $consulta->execute();
        return $consulta->fetch();        
    }

    //función para editar la configuración
    public function editarConfiguracion($semana,$intervalo,$inicio,$fin){
        
        try {
            $sql = "UPDATE configuracion SET semana = :semana, intervalo = :intervalo, hora_inicio = :inicio, hora_fin = :fin";
            $consulta = $this->conexion->prepare($sql);        
            $consulta->bindValue(':semana', $semana, PDO::PARAM_STR); 
            $consulta->bindValue(':intervalo', $intervalo, PDO::PARAM_STR);        
            $consulta->bindValue(':inicio', $inicio, PDO::PARAM_STR);
            $consulta->bindValue(':fin', $fin, PDO::PARAM_STR);     
            echo $consulta->execute();
            //hay que mostrar echo
        } catch (\Throwable $th) {
            echo $th;
        }

    }

    //función para mostrar los datos del administrador
    public function mostrarDatosAdmin($idUsuario){
        $sql = "SELECT id_usuario,token_id,usuario,pass FROM usuarios WHERE rol = 'Admin' and id_usuario = :id_usuario";
        $consulta = $this->conexion->prepare($sql);  
        $consulta->bindValue(':id_usuario', $idUsuario, PDO::PARAM_INT);      
        $consulta->execute();
        return $consulta->fetch();        
    }    

    //función para editar la contraseña del administrador
    public function editarContraseña($pass,$token_id){
        $sql = "UPDATE usuarios SET pass = :pass where token_id = :token_id";
        $consulta = $this->conexion->prepare($sql);        
        $consulta->bindValue(':pass', $pass, PDO::PARAM_STR); 
        $consulta->bindValue(':token_id', $token_id, PDO::PARAM_STR);     
        echo $consulta->execute();
         //hay que mostrar echo
    }

    //función para eliminar las horas y que puedan ser reemplazadas
    public function eliminarHoras(){
        $sql = "DELETE FROM horas";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();
    }

    //función para insertar horas reemplazadas
    public function insertarHoras($horas){         
        $sql = "INSERT INTO horas(hora) VALUES(:hora)";
        $consulta = $this->conexion->prepare($sql);      
        $consulta->bindValue(':hora', $horas, PDO::PARAM_STR);     
        $consulta->execute();
       
    }

    //función para definir los intervalos de las horas
    function intervaloHora($horaInicio, $horaFin, $intervalo) {

        $horaInicio = new DateTime( $horaInicio );
        $horaFin    = new DateTime( $horaFin );
        $horaFin->modify('+1 second'); // Añadimos 1 segundo para que nos muestre $hora_fin
    
        // Si la hora de inicio es superior a la hora fin
        // añadimos un día más a la hora fin
        if ($horaInicio > $horaFin) {
    
            $horaFin->modify('+1 day');
        }
    
        // Establecemos el intervalo en minutos        
        $intervalo = new DateInterval('PT'.$intervalo.'M');
    
        // Sacamos los periodos entre las horas
        $periodo   = new DatePeriod($horaInicio, $intervalo, $horaFin);        
    
        foreach( $periodo as $hora) {
    
            // Guardamos las horas intervalos 
            $horas[] =  $hora->format('H:i');        
  
        }
        
        return $horas;
        
    }
    



}

?>
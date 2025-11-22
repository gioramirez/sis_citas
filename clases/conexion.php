<?php

class Conexion{
    
    public $servername = "localhost"; 
    public $usuario = "root";
    public $contra = "123456";
    public $bd = "bd_citas";
    protected $conexion;

    public function __construct(){        
        try {
            $this->conexion = new PDO("mysql:host=$this->servername;dbname=$this->bd", $this->usuario, $this->contra);
            // set the PDO error mode to exception
            $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
          } catch(PDOException $e) {
            echo "Connection failed: " . $e->getMessage();            
            }
    }    

}

?>








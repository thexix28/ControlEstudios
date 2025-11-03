<?php 

class Database
{
    static public function conectar()
    {
        try {

            $conexion = new PDO("sqlite:C:/xampp/htdocs/control_estudios/database/control_estudios.db");
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $conexion;
        } catch (PDOException $e) {
            echo "Error: ".$e->getMessage();
        }

        
    }
}

?>
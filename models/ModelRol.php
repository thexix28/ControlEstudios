<?php 

class ModelRol
{
    static public function obtenerRoles()
    {
        try {
            
            $db = Database::conectar();

            $query = $db->query("SELECT * FROM roles");

            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return "Ocurrió un error en el query:". " ". $e->getMessage();
        }

    }

    //OBTIENE TODOS LOS ID DE LA TABLA ROLES
    static public function obtenerIDsRoles()
    {
        try {
            
            $db = Database::conectar();

            $query = $db->query("SELECT id FROM roles");

            $registros = $query->fetchALL(PDO::FETCH_COLUMN);
            return $registros;
        } catch (PDOException $e) {
            return "Ocurrió un error en el query:". " ". $e->getMessage();
        }

    }
}
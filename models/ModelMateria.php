<?php 

class ModelMateria
{

    //OBTIENE TODAS LAS MATERIAS QUE EL ESTUDIANTE PUEDE INSCRIBIR
    static public function obtenerMaterias() 
    {
        try {
            $db = Database::conectar();
            $query = $db->query(
                "SELECT 
                materia.id AS idMateria,
                usuario.nombre AS nombreProfesor,
                usuario.apellido AS apellidoProfesor,
                materia.materia AS nombreMateria
                FROM materias AS materia 
                JOIN usuarios AS usuario ON usuario.id = materia.id_profesor"
            );

            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return "Ocurrió un error en el query:". " ". $e->getMessage();
        }
    }


    static public function obtenerMateriasIds()
    {
        try {
            $db = Database::conectar();
            $query = $db->query("SELECT id FROM materias");
            return $query->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            return "Ocurrió un error en el query:". " ". $e->getMessage();
        }
    }

    //OBTIENE TODAS LAS MATERIAS QUE EL PROFESOR TIENE ASIGNADAS
    static public function obtenerMateriasProfesor(int $id_profesor)
    {
        try {
            $db = Database::conectar();
            $query = $db->prepare("SELECT * FROM materias WHERE id_profesor = :id_profesor");
            $query->bindParam(":id_profesor", $id_profesor);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return "Ocurrió un error en el query:". " ". $e->getMessage();
        }
    }

    //Obtiene una materia por su id
    static public function obtenerMateria(int $id)
    {
        try {
            $db = Database::conectar();
            $query = $db->prepare("SELECT * FROM materias WHERE id = :id");
            $query->bindParam(":id", $id);
            $query->execute();
            return $query->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return "Ocurrió un error en el query:". " ". $e->getMessage();
        }
    }


    //OBTIENE TODAS LAS MATERIAS PARA LA VISTA DE INICIO DEL ADMINISTRADOR
    static public function obtenerMateriasAdministrador()
    {
        try {
            $db = Database::conectar();
            $query = $db->prepare("SELECT * FROM materias");
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return "Ocurrió un error en el query:". " ". $e->getMessage();
        }
    }
}
?>
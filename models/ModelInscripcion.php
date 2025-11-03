<?php 
class ModelInscripcion 
{
    static public function insertarInscripcion(int $estudiante, int $materia)
    {
        try {
            $db = Database::conectar();
            $query = $db->prepare("INSERT INTO inscripciones (id_estudiante, id_materia) VALUES(:estudiante, :materia)");
            $query->bindParam(":estudiante", $estudiante);
            $query->bindParam(":materia", $materia);
            $query->execute();

            return $db->lastInsertId();
            //$db = null;
        } catch (PDOException $error) {
            
            return "Ha ocurrido un error con el query: ". $error;
        }
    }


    static public function eliminarPorEstudiante(int $id_estudiante)
    {
        try {
            $db = Database::conectar();
            $query = $db->prepare("DELETE FROM inscripciones WHERE id_estudiante = :id_estudiante");
            $query->bindParam(":id_estudiante", $id_estudiante);
            $query->execute();

            //$db = null;
        } catch (PDOException $error) {
            
            return "Ha ocurrido un error con el query: ". $error;
        }
    }
}

?>
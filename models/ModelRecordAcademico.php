<?php

class ModelRecordAcademico
{
    static public function eliminarRecordAcademico(int $id_nota)
    {
        try {
            $db = Database::conectar();
            $query = $db->prepare("DELETE FROM records_academicos WHERE id_nota = :id_nota");
            $query->bindParam(":id_nota", $id_nota);
            $query->execute();
        } 

        catch (PDOException $error) {
            return "Ha ocurrido un error con el query: ". $error;
        }
    }

    static public function crearRecordAcademico(int $id_nota, int $id_estado)
    {
        try {
            $db = Database::conectar();
            $query = $db->prepare("INSERT INTO records_academicos (id_nota, id_estado) VALUES (:id_nota, :id_estado)");
            $query->bindParam(":id_nota", $id_nota);
            $query->bindParam(":id_estado", $id_estado);
            $query->execute();
        } 

        catch (PDOException $error) {
            return "Ha ocurrido un error con el query: ". $error;
        }
    }


    //OBTIENE EL RECORD ACADEMICO DE UNA MATERIA
    static public function obtenerRecordAcademicoMateria(int $id_materia)
    {
        try {
            $db = Database::conectar();
            $query = $db->prepare("SELECT
            estudiante.nombre ||' '|| estudiante.apellido AS estudiante,
            materia.materia,
            nota.calificacion_final,
            estado.estado,
            estado.id AS estado_id
            FROM records_academicos AS record
            JOIN estados AS estado ON estado.id = record.id_estado
            JOIN notas AS nota ON nota.id = record.id_nota
            JOIN inscripciones AS inscripcion ON inscripcion.id = nota.id_inscripcion
            JOIN usuarios AS estudiante ON estudiante.id = inscripcion.id_estudiante
            JOIN materias AS materia ON materia.id = inscripcion.id_materia 
            WHERE id_materia = :id_materia");
            $query->bindParam(":id_materia", $id_materia);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        } 
        catch (PDOException $error) 
        {
            return "Ha ocurrido un error con el query: ". $error;
        }
    }


    //OBTIENE EL RECORD ACADEMICO DE UN ESTUDIANTE
    static public function obtenerRecordAcademicoEstudiante(int $id_estudiante)
    {
        try {
            $db = Database::conectar();
            $query = $db->prepare("SELECT 
            materia.materia,
            nota.calificacion_final,
            estado.estado,
            estado.id AS estado_id
            FROM usuarios AS usuario
            JOIN inscripciones AS inscripcion ON inscripcion.id_estudiante = usuario.id
            JOIN materias AS materia ON materia.id = inscripcion.id_materia
            JOIN notas AS nota ON nota.id_inscripcion = inscripcion.id
            JOIN records_academicos AS record ON record.id_nota = nota.id
            JOIN estados AS estado ON estado.id = record.id_estado
            WHERE usuario.id = :id_estudiante");
            $query->bindParam(":id_estudiante", $id_estudiante);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        } 
        catch (PDOException $error) 
        {
            return "Ha ocurrido un error con el query: ". $error;
        }
    }
}
?>
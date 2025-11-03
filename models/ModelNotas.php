<?php
class ModelNotas
{
    static public function insertarNotas(int $id_inscripcion)
    {
        try {
            $db = Database::conectar();
            $query = $db->prepare("INSERT INTO notas (e1, e2, p1, e3, e4, p2, id_inscripcion) VALUES (NULL, NULL, NULL, NULL, NULL, NULL, :id_inscripcion)");
            $query->bindParam(":id_inscripcion", $id_inscripcion);
            $query->execute();
        } catch (PDOException $error) {
            
            return "Ha ocurrido un error con el query: ". $error;
        }
    }


    //OBTIENE TODAS LAS NOTAS DE TODAS LAS MATERIAS DE UN ESTUDIANTE
    static public function obtenerNotasEstudiante(int $id_estudiante)
    {
        try {
            $db = Database::conectar();
            $query = $db->prepare("SELECT
            materia.materia,
            nota.e1,
            nota.e2,
            nota.p1,
            nota.e3,
            nota.e4,
            nota.p2,
            nota.calificacion_acumulada,
            nota.calificacion_final 
            FROM inscripciones AS inscripcion
            JOIN notas AS nota ON nota.id_inscripcion = inscripcion.id
            JOIN materias AS materia ON materia.id = inscripcion.id_materia
            WHERE inscripcion.id_estudiante = :id_estudiante");

            $query->bindParam(":id_estudiante", $id_estudiante);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $error) {
            return "Ha ocurrido un error con el query: ". $error;
        }
    }


    //OBTIENE TODAS LAS NOTAS DE UNA MATERIA
    static public function obtenerNotasMateria(int $id_materia)
    {
        try {
            $db = Database::conectar();
            $query = $db->prepare("SELECT
            inscripcion.id AS id_inscripcion,
            usuario.id AS id_estudiante,
            usuario.nombre || ' ' || usuario.apellido AS estudiante,
            materia.materia,
            nota.e1,
            nota.e2,
            nota.p1,
            nota.e3,
            nota.e4,
            nota.p2,
            nota.calificacion_acumulada,
            nota.calificacion_final 
            FROM inscripciones AS inscripcion
            JOIN usuarios as usuario ON usuario.id = inscripcion.id_estudiante
            JOIN notas AS nota ON nota.id_inscripcion = inscripcion.id
            JOIN materias AS materia ON materia.id = inscripcion.id_materia
            WHERE inscripcion.id_materia = :id_materia");

            $query->bindParam(":id_materia", $id_materia);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $error) {
            return "Ha ocurrido un error con el query: ". $error;
        }
    }


    static public function actualizarNotas(int $id_inscripcion, array $notas, float $acumulado, int $final)
    {
        //print_r($notas);
        //die();
        try {
            $db = Database::conectar();
            $query = $db->prepare("UPDATE notas SET 
            e1 = :e1, 
            e2 = :e2,
            p1 = :p1,
            e3 = :e3,
            e4 = :e4,
            p2 = :p2, 
            calificacion_acumulada = :acumulado,
            calificacion_final = :final
            WHERE id_inscripcion = :id_inscripcion
                 ");

            $query->bindParam(":id_inscripcion", $id_inscripcion);
            $query->bindParam(":e1", $notas[0]['nota']);
            $query->bindParam(":e2", $notas[1]['nota']);
            $query->bindParam(":p1", $notas[2]['nota']);
            $query->bindParam(":e3", $notas[3]['nota']);
            $query->bindParam(":e4", $notas[4]['nota']);
            $query->bindParam(":p2", $notas[5]['nota']);
            $query->bindParam(":acumulado", $acumulado);
            $query->bindParam(":final", $final);
            $query->execute();
        } catch (PDOException $error) {
            return "Ha ocurrido un error con el query: ". $error;
        }
    }

    //OBTIENE LAS NOTAS DE UNA INSCRIPCION
    static public function obtenerNotasInscripcion(int $id_inscripcion)
    {
        try {
            $db = Database::conectar();
            $query = $db->prepare("SELECT * FROM notas WHERE id_inscripcion = :id_inscripcion");
            $query->bindParam(":id_inscripcion", $id_inscripcion);
            $query->execute();
            return $query->fetch(PDO::FETCH_ASSOC);
        } 

        catch (PDOException $error) {
            return "Ha ocurrido un error con el query: ". $error;
        }
    }
}



?>
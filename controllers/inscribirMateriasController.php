<?php

class inscribirMateriasController
{
    public function inscribirMaterias(Estudiante $estudiante)
    {
        $respuesta = ['success'=> false, 'error'=> false];
        
        if($this->verificarMaterias($estudiante->materias))
        {
                ModelInscripcion::eliminarPorEstudiante($estudiante->id);
                $estudiante->inscribirMaterias();

                $respuesta['success'] = "Inscripción realizada";
        }

        else
        {
                $respuesta['error'] = "Por favor selecciona Materias Válidas";
        }

        return $respuesta;
    }


    //Verifica que las materias que el estudiante desea inscribir existan en la bd
    public function verificarMaterias(array $materias)
    {
        $respuesta =  true;
        $materiasIds = ModelMateria::obtenerMateriasIds();

        foreach ($materias as $materia) 
        {
            if(!in_array($materia, $materiasIds))
            {
                $respuesta = false;
            }
        }

        return $respuesta;
    }


}

?>
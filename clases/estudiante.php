<?php 

class Estudiante extends Usuario 
{
    public $materias;

    public function __construct( string $nombre, string $apellido, string $correo, string $clave, int $rol, int $id, array $materias = null)
    {
        parent::__construct($nombre, $apellido, $correo, $clave, $rol, $id);
        $this->materias = $materias;
    }

    public function inscribirMaterias()
    {
        foreach($this->materias as $materia)
        {
            //La funcion insertarInscripcion inserta una nueva inscripcion en la bd y ademas retorna el id de dicha inscripcion que acaba de insertarse
           $id_inscripcion = ModelInscripcion::insertarInscripcion($this->id, $materia);

           //Luego utilizamos ese id para rellenar el campo de la llave foranea id_inscripcion en la tabla notas
           ModelNotas::insertarNotas($id_inscripcion);
        }
    }

    public function retirarMaterias()
    {

    }
}
?>
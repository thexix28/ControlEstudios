<?php 


    $materias;
    if($_SESSION['usuario']['id_rol'] === 1)
    {
        $materias = ModelMateria::obtenerMateriasProfesor($_SESSION['usuario']['id']);
    }

    else if($_SESSION['usuario']['id_rol'] === 3)
    {
        $materias = ModelMateria::obtenerMateriasAdministrador();
    }

?>
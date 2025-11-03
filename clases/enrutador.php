<?php

class Enrutador
{
    static public function redireccionamiento()
    {
        $usuario = $_SESSION['usuario'];
        $rol = $usuario['id_rol'];

        //print_r("en archivo redireccionar");
        //die();

        switch ($rol) {

            //CASO 1: PROFESOR
            case 1:
                header("location: ./inicio_profesor.php");
            break;

            //CASO 2: ESTUDIANTE
            case 2:
                header("location: ./inicio_estudiante.php");
            break;

            //CASO 3: ADMINISTRADOR
            case 3:
                header("location: ./inicio_administrador.php");
            break;
        }
    }
}
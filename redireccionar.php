<?php

    session_start();

    if(isset($_SESSION['usuario']))
    {
        $usuario = $_SESSION['usuario'];
        $rol = $usuario['id_rol'];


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

    else{
        header("location: ./login.php");
    }



?>
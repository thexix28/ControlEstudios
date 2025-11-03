<?php

    require "./clases/enrutador.php";
    session_start();
    if(isset($_SESSION['usuario']))
    {
        Enrutador::redireccionamiento();
    }

    else
    {
        header("location: ./login.php");
    }

?>


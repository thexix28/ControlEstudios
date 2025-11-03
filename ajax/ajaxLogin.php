<?php

header('Content-type: application/json');
require "../database/connect.php";
require "../clases/enrutador.php";
require "../models/ModelRol.php";
require "../models/ModelUsuario.php";
require "../clases/usuario.php";
require "../controllers/sesionController.php";

$controlador = new SesionController();
$respuesta = null;

if(isset($_POST['iniciar_sesion']))
{

    $correo = $_POST['correo'];
    $clave = $_POST['clave'];
    $respuesta = $controlador->iniciarSesion($correo, $clave);
}


echo json_encode($respuesta);
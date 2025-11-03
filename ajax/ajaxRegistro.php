<?php 

header('Content-type: application/json');
require "../database/connect.php";
require "../models/ModelRol.php";
require "../models/ModelUsuario.php";
require "../clases/usuario.php";
require "../controllers/registroController.php";

$controlador = new RegistroController();
$respuesta = null;

if(isset($_POST['crear_usuario']))
{
    $usuario = new Usuario($_POST['nombre'], $_POST['apellido'], $_POST['correo'], $_POST['clave'], 2);

    $respuesta = $controlador->registrarUsuario($usuario);
}


echo json_encode($respuesta);






?>
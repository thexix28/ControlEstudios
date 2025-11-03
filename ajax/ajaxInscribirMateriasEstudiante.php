<?php

header('Content-type: application/json');
require "../database/connect.php";
require "../clases/usuario.php";
require "../clases/estudiante.php";
require "../models/ModelNotas.php";
require "../models/ModelMateria.php";
require "../models/ModelInscripcion.php";
require "../controllers/inscribirMateriasController.php";

$respuesta = null;
$controlador = new inscribirMateriasController();
if(isset($_POST['inscribir']))
{
    session_start();
    $usuario = $_SESSION['usuario'];
    if(isset($_POST['materias']))
    {
        $materias = $_POST['materias'];
    
        $estudiante = new Estudiante($usuario['nombre'], $usuario['apellido'], $usuario['correo'], $usuario['clave'],$usuario['id_rol'], $usuario['id'], $materias);
    
        $respuesta = $controlador->inscribirMaterias($estudiante);
    }

    else
    {
        $respuesta = ['error' => "Debes seleccionar al menos una materia"];
    }
}


if(isset($_GET['todas']))
{
    $respuesta = ModelMateria::obtenerMaterias();
}

echo json_encode($respuesta);
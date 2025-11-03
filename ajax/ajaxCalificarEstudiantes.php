<?php

header('Content-type: application/json');
require "../database/connect.php";
require "../models/ModelRecordAcademico.php";
require "../models/ModelNotas.php";
require "../controllers/calificarEstudiantesController.php";

$respuesta = null;
$controlador = new CalificarEstudiantesController();

if($_SERVER['REQUEST_METHOD'] == 'PUT')
{
    $json = file_get_contents('php://input');
    $notas = json_decode($json, true);
    $accion = $notas['accion'];
    unset($notas['accion']);
    $respuesta = $notas;
    $respuesta = $controlador->calificar($notas['notas'], $accion);
}

echo json_encode($respuesta);
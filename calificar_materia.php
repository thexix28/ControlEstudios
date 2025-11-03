<?php
require "./clases/enrutador.php"; 
require "./database/connect.php";
require "./models/ModelNotas.php";
require "./models/ModelMateria.php";

session_start();


if(isset($_SESSION['usuario']))
{
   

    if($_SESSION['usuario']['id_rol'] !== 1 && $_SESSION['usuario']['id_rol'] !== 3)
    {
		
        Enrutador::redireccionamiento();
    }
}
else{
    header("location: ./login.php");
}

$materia;
$notas;

if(isset($_GET['id']))
{

    $materia = ModelMateria::obtenerMateria($_GET['id']);


    if($materia['id_profesor'] === $_SESSION['usuario']['id'] || $_SESSION['usuario']['id_rol'] === 3)
    {
        $notas = ModelNotas::obtenerNotasMateria($_GET['id']);
   
    }

    else
    {
        Enrutador::redireccionamiento();
    }
}

?>




<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Estudios Carmer</title>
	<link href="css/bootstrap.min.css" rel="stylesheet">
	<link href="css/datepicker3.css" rel="stylesheet">
	<link href="css/styles.css" rel="stylesheet">
	<link rel="stylesheet" href="./css/calificar_materia.css">
</head>
<body>
    <?php include "./includes/lista_materias.php"?>
	<?php include "./components/header.php"?>
<main>
	<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
		<div class="row">
			<ol class="breadcrumb">
				<li><a href="#">
					<em class="fa fa-home"></em>
				</a></li>
				<li class="active">Calificar </li>
			</ol>
		</div>
		
		<div class="row">
			<div class="col-lg-12">

				<h1 class="page-header text-center"><?php echo 'Calificar '. $materia['materia'] ?></h1>
			</div>
		</div>
	

	<?php if(count($notas) > 0):?>
		<form  method = "post"id = "form">
			<div class = "table-responsive">
					<table class="table table-bordered">
						<thead>
							<tr>
							<th scope="col">Estudiante</th>
							<th scope="col">E.1</th>
							<th scope="col">E.2</th>
							<th scope="col">P.1</th>
							<th scope="col">E.4</th>
							<th scope="col">E.5</th>
							<th scope="col">P.2</th>
							<th scope="col">ACUM</th>
							<th scope="col">C.F</th>
							</tr>
						</thead>
						<tbody id = "tbody">
						<?php foreach($notas as $nota):?>
							<tr data-inscripcion="<?php echo $nota['id_inscripcion'] ?>">
								<td scope="row"><?php echo $nota['estudiante']?></td>
								<td>
									<input class = "nota" data-evaluacion = "e1" data-inscripcion = "<?php echo $nota['id_inscripcion'] ?>"  type="text"  value = "<?php echo $nota['e1']?>">
								</td>
								<td>
									<input class = "nota" data-inscripcion = "<?php echo $nota['id_inscripcion'] ?>" data-evaluacion = "e2"  type="text"  value = "<?php echo $nota['e2']?>">
								</td>
								<td>
									<input class = "nota" data-inscripcion = "<?php echo $nota['id_inscripcion'] ?>" data-evaluacion = "p1"  type="text"  value = "<?php echo $nota['p1']?>">
								</td>
								<td>
									<input class = "nota" data-inscripcion = "<?php echo $nota['id_inscripcion'] ?>" data-evaluacion = "e3"  type="text"  value = "<?php echo $nota['e3']?>">
								</td>
								<td>
									<input class = "nota" data-inscripcion = "<?php echo $nota['id_inscripcion'] ?>" data-evaluacion = "e4"  type="text"  value = "<?php echo $nota['e4']?>">
								</td>
								<td>
									<input class = "nota" data-inscripcion = "<?php echo $nota['id_inscripcion'] ?>" data-evaluacion = "p2"  type="text"  value = "<?php echo $nota['p2']?>">
								</td>
								<td>
									<input class = "nota" data-acumulada = "true" data-inscripcion = "<?php echo $nota['id_inscripcion'] ?>"  disabled  type="text"  value = "<?php echo $nota['calificacion_acumulada']?>">
								</td>
								<td>
									<input class = "nota" data-final = "true" data-inscripcion = "<?php echo $nota['id_inscripcion'] ?>" disabled  type="text"  value = "<?php echo $nota['calificacion_final']?>">
								</td>
		
							</tr>
						<?php endforeach;?>
						</tbody>
					</table>
					
				</div>
				<div class = "contenedor-botones">
					<input type="submit" id = "guardar" class = "btn btn-primary fw-bold" value = "Guardar Cambios">
					<input type="submit" id = "finalizar" class = "btn btn-success fw-bold " value = "Finalizar Notas">
				</div>
		</form>
	<?php else:?>
		<div class = "text-center">
			<p class = "text-center parrafo">Aún no Existen Estudiantes Inscritos En Esta Materiaa</p>
			<a href="./redireccionar.php" class = "btn btn-primary enlace">Volver A Inicio</a>
		</div>
	<?php endif;?>

	</div>	
    
</main>		
	
	<script src="js_plantilla/jquery-1.11.1.min.js"></script>
	<script src="js_plantilla/bootstrap.min.js"></script>
	<script src="js_plantilla/chart.min.js"></script>
	<script src="js_plantilla/chart-data.js"></script>
	<script src="js_plantilla/easypiechart.js"></script>
	<script src="js_plantilla/easypiechart-data.js"></script>
	<script src="js_plantilla/bootstrap-datepicker.js"></script>
	<script src="js_plantilla/custom.js"></script>
	</script>
		
</body>
<script src="https://kit.fontawesome.com/dcc23f876d.js" crossorigin="anonymous"></script>
<script src="./js/calificar_materia.js"></script>
</html>
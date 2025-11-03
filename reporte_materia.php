<?php
require "./clases/enrutador.php"; 
require "./database/connect.php";
require "./models/ModelMateria.php";
require "./models/ModelRecordAcademico.php";

session_start();

if(isset($_SESSION['usuario']))
{
    

    //SI EL USUARIO NO ES PROFESOR Y TAMPOCO ES ADMINISTRADOR ENTONCES NO PUEDE TENER ACCESO A ESTA VISTA
    if($_SESSION['usuario']['id_rol'] !== 1 && $_SESSION['usuario']['id_rol'] !== 3)
    {
        Enrutador::redireccionamiento();
    }


}

else{
    header("location: ./login.php");
}

$materia;
$record;

if(isset($_GET['id']))
{
    $materia = ModelMateria::obtenerMateria($_GET['id']);
    $records = ModelRecordAcademico::obtenerRecordAcademicoMateria($_GET['id']);
}

else
{
    Enrutador::redireccionamiento();
}

//SI EL USUARIO ES PROFESOR PERO NO ESTÁ DICTANDO ESTA MATERIA ENTONCES NO PUEDE ACCEDER A ESTA VISTA
if($_SESSION['usuario']['id_rol'] == 1 && $materia['id_profesor'] !== $_SESSION['usuario']['id'])
{
    Enrutador::redireccionamiento();
}




?>




<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Lumino - Dashboard</title>
	<link href="css/bootstrap.min.css" rel="stylesheet">
	<link href="css/font-awesome.min.css" rel="stylesheet">
	<link href="css/datepicker3.css" rel="stylesheet">
	<link href="css/styles.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/reporte_materia.css">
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
				<li class="active">Reporte</li>
			</ol>
		</div>
		
		<div class="row">
			<div class="col-lg-12">
				<h1 class="page-header text-center">Reporte de <?php echo $materia['materia']?> </h1>
			</div>
		</div>

        <?php if(count($records) > 0):?>
            <div class = "table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                        <th scope="col">Estudiante</th>
                        <th scope="col">Calificación</th>
                        <th scope="col">Estado</th>
                        </tr>
                    </thead>
                    <tbody id = "tbody">
                    <?php foreach($records as $record):?>
                        <?php if($record['estado_id'] == 1): ?>
                            <tr class = "aprobado">
                                <td scope="row"><?php echo $record['estudiante']?></td>
                                <td><?php echo $record['calificacion_final']?></td>
                                <td><?php echo $record['estado']?></td>
                            </tr>
                        <?php else: ?>
                            <tr class = "reprobado">
                                <td scope="row"><?php echo $record['estudiante']?></td>
                                <td><?php echo $record['calificacion_final']?></td>
                                <td><?php echo $record['estado']?></td>
                            </tr>
                        <?php endif;?>
                    <?php endforeach;?>
                    </tbody>
                </table>     
            </div>

        <?php else:?>
        <div class = "text-center">
			<p class = "text-center parrafo">Aún no Se han finalizado las notas de esta materia</p>
			<a href="./calificar_materia.php?id=<?php echo $materia['id']?>" class = "btn btn-primary fw-bold">Finalizar Notas</a>
		</div>
        <?php endif; ?>
	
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
	<script>
		/*window.onload = function () {
	var chart1 = document.getElementById("line-chart").getContext("2d");
	window.myLine = new Chart(chart1).Line(lineChartData, {
	responsive: true,
	scaleLineColor: "rgba(0,0,0,.2)",
	scaleGridLineColor: "rgba(0,0,0,.05)",
	scaleFontColor: "#c5c7cc"
	});
};*/
	</script>
		
</body>

<script src="https://kit.fontawesome.com/dcc23f876d.js" crossorigin="anonymous"></script>
</html>
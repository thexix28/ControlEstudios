<?php
require "./clases/enrutador.php"; 

session_start();


if(isset($_SESSION['usuario']))
{
    

    if($_SESSION['usuario']['id_rol'] !== 2)
    {
        Enrutador::redireccionamiento();
    }
}
else{
    header("location: ./login.php");
}

require "./database/connect.php";
require "./models/ModelNotas.php";

$notas = ModelNotas::obtenerNotasEstudiante($_SESSION['usuario']['id']);

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Estudios Carmer</title>
	<link href="css/bootstrap.min.css" rel="stylesheet">
	<link href="css/font-awesome.min.css" rel="stylesheet">
	<link href="css/datepicker3.css" rel="stylesheet">
	<link href="css/styles.css" rel="stylesheet">
	<link rel="stylesheet" href="./css/inicio_estudiante.css">
</head>
<body>

	<?php include "./components/header.php"?>
<main>
	<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
		<div class="row">
			<ol class="breadcrumb">
				<li><a href="#">
					<em class="fa fa-home"></em>
				</a></li>
				<li class="active">Mis Calificaciones</li>
			</ol>
		</div>
		
		<div class="row">
			<div class="col-lg-12">
				<h1 class="page-header text-center">Mis Calificaciones</h1>
			</div>
		</div>
		
	

	<?php if(count($notas) > 0):?>
        <div class = "table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                    <th scope="col">Materia</th>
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
                <tbody>
				<?php foreach($notas as $nota):?>
                    <tr>
                        <th scope="row"><?php echo $nota['materia']?></th>
                        <td><?php echo $nota['e1']?></td>
                        <td><?php echo $nota['e2']?></td>
                        <td><?php echo $nota['p1']?></td>
						<td><?php echo $nota['e3']?></td>
                        <td><?php echo $nota['e4']?></td>
                        <td><?php echo $nota['p2']?></td>
						<td><?php echo $nota['calificacion_acumulada']?></td>
                        <td><?php echo $nota['calificacion_final']?></td>
                    </tr>
				<?php endforeach;?>
                </tbody>
            </table>
            
        </div>
	<?php else:?>
		<div class = "text-center">
			<p class = "text-center parrafo">Aún no Posees Materias Inscritas</p>
			<a href="./inscribir_materias_estudiante.php" class = "btn btn-primary enlace">Inscribir Mis Materias</a>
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
	<script>
		window.onload = function () {
	var chart1 = document.getElementById("line-chart").getContext("2d");
	window.myLine = new Chart(chart1).Line(lineChartData, {
	responsive: true,
	scaleLineColor: "rgba(0,0,0,.2)",
	scaleGridLineColor: "rgba(0,0,0,.05)",
	scaleFontColor: "#c5c7cc"
	});
};
	</script>
		
</body>

<script src="https://kit.fontawesome.com/dcc23f876d.js" crossorigin="anonymous"></script>
</html>
<?php
require "./clases/enrutador.php"; 
require "./database/connect.php";
require "./models/ModelMateria.php";

session_start();

if(isset($_SESSION['usuario']))
{

    if($_SESSION['usuario']['id_rol'] !== 1)
    {
        Enrutador::redireccionamiento();
    }
}
else{
    header("location: ./login.php");
}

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
	<link rel="stylesheet" href="./css/inicio_profesor.css">
	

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
				<li class="active">Mis Materias</li>
			</ol>
		</div>
		
		<div class="row">
			<div class="col-lg-12">
				<h1 class="page-header text-center">Mis Materias</h1>
			</div>
		</div>

		<div class = "contenedor-materias" id = "contenedorMaterias">
        
        <?php foreach($materias as $materia):?>
            <div class = "text-center materia">
                <p class = "fw-bold titulo-materia"><?php echo $materia['materia']?></p>
                <a href= "<?php echo './calificar_materia.php?id='.$materia['id']?>" class = "btn btn-primary fw-bold">Calificar</a>
                <a href="<?php echo './reporte_materia.php?id='.$materia['id']?>" class = "btn btn-success fw-bold">Reporte</a>
            </div>
        <?php endforeach;?>
        </div>
	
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
	</script>
		
</body>

<script src="https://kit.fontawesome.com/dcc23f876d.js" crossorigin="anonymous"></script>
</html>
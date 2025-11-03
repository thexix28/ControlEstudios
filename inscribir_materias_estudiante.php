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
	<link rel="stylesheet" href="./libraries/node_modules/sweetalert2/dist/sweetalert2.css">
    <link href="css/inscribir_materias.css" rel="stylesheet">
	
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
				<li class="active">Inscribir Materias</li>
			</ol>
		</div>
		
        <div>
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header text-center">Inscribir Materias</h1>
                </div>
            </div>
            
    
      
                <form action=""  id = "formulario">
					<div class = "contenedor-materias" id = "contenedorMaterias">
					
                    </div>
                </form>
        </div>
            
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
		
		<script  src = "./js/inscribir_materias_estudiante.js" ></script>
</body>
<script src="https://kit.fontawesome.com/dcc23f876d.js" crossorigin="anonymous"></script>
</html>
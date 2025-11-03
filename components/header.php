<?php
$usuario = $_SESSION['usuario'];

?>
<header>
	<nav class="navbar navbar-custom navbar-fixed-top" role="navigation">
		<div class="container-fluid">
			<div class="navbar-header">
				<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#sidebar-collapse"><span class="sr-only">Toggle navigation</span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span></button>
				<a class="navbar-brand titulo-app" href="#"><span>Control de </span>Estudios</a>
			</div>
		</div>
	</nav>
	<div id="sidebar-collapse" class="col-sm-3 col-lg-2 sidebar">
		<div class="profile-sidebar">
			<div class="profile-userpic">
				<img src="./imagenes/perfil.jpg" class="img-responsive" alt="">
			</div>
			<div class="profile-usertitle">
				<div class="profile-usertitle-name"><?php echo $usuario['nombre'] . " ". $usuario['apellido'] ?></div>
				<div class="profile-usertitle-status"><span class="indicator label-success"></span>Online</div>
			</div>
			<div class="clear"></div>
		</div>
		<div class="divider"></div>
		<ul class="nav menu">
			<?php if($usuario['id_rol'] == 2):?>
				<li><a href="./inicio_estudiante.php"><em class="fa-solid fa-book">&nbsp;</em>Mis Calificaciones</a></li>
				<li><a href="./reporte_estudiante.php"><em class="fa-solid fa-graduation-cap">&nbsp;</em>Mi Record Académico</a></li>
				<li><a href="./inscribir_materias_estudiante.php"><em class="fa-solid fa-file-pen">&nbsp;</em>Inscribir Materias</a></li>
			<?php endif;?>

			<?php if($usuario['id_rol'] == 1 || $usuario['id_rol'] == 3):?>

				<li><a href="./inicio_profesor.php"><em class="fa-solid fa-house">&nbsp;</em>Inicio</a></li>
				<li class="parent "><a data-toggle="collapse" href="#sub-item-1">
					<em class="fa fa-navicon">&nbsp;</em>Calificar<span data-toggle="collapse" href="#sub-item-1" class="icon pull-right"><em class="fa fa-plus"></em></span>
					</a>
					<ul class="children collapse" id="sub-item-1">
					<?php for($i=0; $i < count($materias); $i++):?>
						<li><a class="item-dropdown" href="<?php echo './calificar_materia.php?id='.$materias[$i]['id']?>">
							<span class="fa fa-arrow-right">&nbsp;</span><?php echo $materias[$i]['materia']?>
						</a></li>
					<?php endfor;?>
					</ul>
				</li>

				<li class="parent "><a data-toggle="collapse" href="#sub-item-2">
					<em class="fa fa-navicon">&nbsp;</em>Reportes<span data-toggle="collapse" href="#sub-item-2" class="icon pull-right"><em class="fa fa-plus"></em></span>
					</a>
					<ul class="children collapse" id="sub-item-2">
					<?php for($i=0; $i < count($materias); $i++):?>
						<li><a class="item-dropdown" href="<?php echo './reporte_materia.php?id='.$materias[$i]['id']?>">
							<span class="fa fa-arrow-right">&nbsp;</span><?php echo $materias[$i]['materia']?>
						</a></li>
					<?php endfor;?>
					</ul>
				</li>
			<?php endif;?>
			<li><a href="./cerrar_sesion.php"><em class="fa fa-power-off">&nbsp;</em>Cerrar Sesión</a></li>
		</ul>
	</div>
	
</header>
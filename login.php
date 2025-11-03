<?php 


require "./clases/enrutador.php";

session_start();

if(isset($_SESSION['usuario']))
{
    Enrutador::redireccionamiento();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estudios Carmer</title>
    <link rel="stylesheet" href="./bootstrap/css/bootstrap.css">
    <link rel="stylesheet" href="./css/login.css">
  
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

</head>
<body class="principal-login">
    
    <div class="contenedor-form">

        

        <div class="fondo">

          <img src="./imagenes/isotipo.png" class="logo">

          <div class="capa-de-fondo"></div>

        </div>

        <div class="formulario">

            <form id = "form" class="formulario--form">

                <h2 class="titulo">Control de Estudios</h2>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label cabecera-input">Correo</label>
                    <input type="email" class="form-control" id="correo" name = "correo">
                </div>
                
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label cabecera-input">Clave</label>
                    <input type="password" class="form-control" name = "clave" id="clave">
                </div>

                <button type="submit" class="btn btn-primary botones">Iniciar Sesion</button>
                <a class = "d-block ms-2 mt-3" href="./registrar.php">Ir a Registro</a>
            </form>

         

        </div>

    </div>

</body>
<script src="./bootstrap/js/bootstrap.js"></script>
<script src="./js/iniciarSesion.js"></script>
</html>